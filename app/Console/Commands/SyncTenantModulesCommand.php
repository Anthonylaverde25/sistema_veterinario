<?php

namespace App\Console\Commands;

use App\Models\Admin\Module as AdminModule;
use App\Models\Admin\Tenant;
use App\Models\Admin\TenantCompany;
use App\Models\Module;
use App\Services\Admin\TenantResolverService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SyncTenantModulesCommand extends Command
{
    protected $signature = 'tenant:sync-modules
                            {--tenant= : Frontend URL or domain of a single tenant}
                            {--all : Apply to all registered tenants}';

    protected $description = 'Synchronize the module catalog and company licenses from the Landlord to the tenant database(s)';

    public function __construct(
        private readonly TenantResolverService $resolver
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $tenantOption = $this->option('tenant');
        $all = $this->option('all');

        if ($tenantOption === null && ! $all) {
            $this->error('Specify --tenant=<url|domain> or --all.');
            $this->line('  Example: php artisan tenant:sync-modules --tenant=http://localhost:5173');
            $this->line('  Example: php artisan tenant:sync-modules --all');

            return self::FAILURE;
        }

        $tenants = $this->resolveTenants($tenantOption, $all);

        if ($tenants->isEmpty()) {
            $this->error('No tenants found.');

            return self::FAILURE;
        }

        $failed = 0;

        foreach ($tenants as $tenant) {
            $label = $tenant->frontend_url ?? $tenant->domain ?? $tenant->db_database;
            $this->newLine();
            $this->info("--- Syncing modules for: {$label} (DB: {$tenant->db_database}) ---");

            try {
                $this->resolver->setTenantConnectionFromModel($tenant);
                $this->syncModules($tenant);
                $this->info("✅ OK: {$label}");
            } catch (\Throwable $e) {
                $this->error('Error: '.$e->getMessage());
                if ($this->output->isVerbose()) {
                    $this->line($e->getTraceAsString());
                }
                $failed++;
            }
        }

        $this->newLine();

        if ($failed > 0) {
            $this->warn("Completed with {$failed} error(s).");

            return self::FAILURE;
        }

        $this->info('All tenants synchronized successfully.');

        return self::SUCCESS;
    }

    /**
     * @return \Illuminate\Support\Collection<int, Tenant>
     */
    private function resolveTenants(?string $tenantOption, bool $all): \Illuminate\Support\Collection
    {
        if ($all) {
            return Tenant::on('admin')->orderBy('id')->get();
        }

        $tenant = $this->resolver->getTenantByIdentifier(trim($tenantOption));

        return collect([$tenant]);
    }

    /**
     * Synchronize the module catalog and company licenses for a single tenant.
     */
    private function syncModules(Tenant $tenant): void
    {
        // Step 1: Sync the master module catalog to the tenant's local modules table
        $adminModules = AdminModule::on('admin')->where('is_active', true)->get();
        $this->line("  Found {$adminModules->count()} active master modules.");

        foreach ($adminModules as $adminModule) {
            Module::on('tenant')->updateOrCreate(
                ['code' => $adminModule->code],
                ['name' => $adminModule->name]
            );
        }

        $this->line('  ✔ Module catalog synchronized.');

        // Step 2: Sync company_module licenses from Landlord to local
        $tenantCompanies = TenantCompany::on('admin')
            ->where('tenant_id', $tenant->id)
            ->with('modules')
            ->get();

        if ($tenantCompanies->isEmpty()) {
            $this->line('  ⚠ No mirrored companies found for this tenant. Skipping license sync.');

            return;
        }

        // Build a code-to-local-ID map for the tenant's modules
        $localModuleMap = Module::on('tenant')->pluck('id', 'code')->toArray();

        // Clear existing local licenses and re-insert from Landlord
        DB::connection('tenant')->table('company_module')->delete();

        $insertRows = [];

        foreach ($tenantCompanies as $tenantCompany) {
            /** @var AdminModule $adminModule */
            foreach ($tenantCompany->modules as $adminModule) {
                $localModuleId = $localModuleMap[$adminModule->code] ?? null;

                if ($localModuleId !== null) {
                    $insertRows[] = [
                        'company_id' => $tenantCompany->local_company_id,
                        'module_id' => $localModuleId,
                    ];
                }
            }
        }

        if (count($insertRows) > 0) {
            DB::connection('tenant')->table('company_module')->insert($insertRows);
        }

        $this->line("  ✔ {$tenantCompanies->count()} companies synced with ".count($insertRows).' license(s).');
    }
}
