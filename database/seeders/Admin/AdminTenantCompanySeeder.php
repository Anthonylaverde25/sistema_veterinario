<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\Module;
use App\Models\Admin\Tenant;
use App\Models\Admin\TenantCompany;
use Illuminate\Database\Seeder;

class AdminTenantCompanySeeder extends Seeder
{
    /**
     * Seed mirrored companies and their module licenses for the demo tenant.
     *
     * This seeder assumes:
     * - The demo tenant already exists in the admin.tenants table.
     * - The demo tenant has 5 local companies (IDs 1-5) as created by CompanySeeder.
     * - Modules have already been seeded via AdminModuleSeeder.
     */
    public function run(): void
    {
        $tenant = Tenant::on('admin')->first();

        if ($tenant === null) {
            $this->command->info('Creating default demo tenant in admin database...');
            $tenant = Tenant::on('admin')->create([
                'name' => 'Demo Tenant',
                'domain' => 'localhost',
                'frontend_url' => 'http://localhost:5173',
                'db_host' => '127.0.0.1',
                'db_port' => 3306,
                'db_database' => 'tenant_local_db',
                'db_username' => 'root',
                'db_password' => null,
            ]);
        }

        $companyNames = [
            1 => 'Tech Solutions Argentina S.A.',
            2 => 'Inversiones del Sur S.R.L.',
            3 => 'Comercial Norte S.A.',
            4 => 'Logística Express S.A.',
            5 => 'Servicios Profesionales del Oeste',
            6 => 'Distribuidora Solo Ventas S.A.',
            7 => 'Importadora Solo Compras S.R.L.',
        ];

        // Register all demo companies in the central mirror
        foreach ($companyNames as $localId => $name) {
            TenantCompany::firstOrCreate(
                ['tenant_id' => $tenant->id, 'local_company_id' => $localId],
                ['name' => $name]
            );
        }

        $this->command->info('✅ Admin: '.TenantCompany::where('tenant_id', $tenant->id)->count().' tenant companies mirrored.');

        // Assign module licenses per company
        $allModules = Module::on('admin')->pluck('id')->toArray();
        $salesAndPos = Module::on('admin')->whereIn('code', ['sales', 'pos'])->pluck('id')->toArray();
        $salesOnly = Module::on('admin')->where('code', 'sales')->pluck('id')->toArray();
        $purchasesOnly = Module::on('admin')->where('code', 'purchases')->pluck('id')->toArray();

        $tenantCompanies = TenantCompany::where('tenant_id', $tenant->id)->get();

        foreach ($tenantCompanies as $company) {
            if ($company->local_company_id === 1) {
                // Company 1: All modules licensed (full access)
                $company->modules()->syncWithoutDetaching($allModules);
            } elseif (in_array($company->local_company_id, [2, 3, 4, 5])) {
                // Other companies (2-5): Only sales + pos (PLG demo scenario)
                $company->modules()->syncWithoutDetaching($salesAndPos);
            } elseif ($company->local_company_id === 6) {
                // Company 6: Only sales module
                $company->modules()->syncWithoutDetaching($salesOnly);
            } elseif ($company->local_company_id === 7) {
                // Company 7: Only purchases module
                $company->modules()->syncWithoutDetaching($purchasesOnly);
            }
        }

        $this->command->info('✅ Admin: Module licenses assigned.');
    }
}
