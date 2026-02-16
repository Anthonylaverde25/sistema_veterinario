<?php

namespace App\Console\Commands;

use App\Models\Admin\Tenant;
use App\Services\Admin\TenantResolverService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class TenantDatabaseCommand extends Command
{
    protected $signature = 'tenant:db
                            {--tenant= : Frontend URL o dominio de un solo tenant (ej. https://cliente.test)}
                            {--all : Aplicar a todos los tenants registrados}
                            {--create : Crear la base de datos si no existe}
                            {--migrate : Ejecutar migraciones}
                            {--fresh : Ejecutar migrate:fresh (borra tablas y vuelve a migrar)}
                            {--seed : Ejecutar todos los seeders después de migrar}
                            {--seeder= : Ejecutar solo un seeder (ej. DatabaseSeeder o RoleSeeder)}
                            {--force : No pedir confirmación en --fresh}';

    protected $description = 'Gestiona la base de datos de uno o más tenants: crear BD, migrate, fresh y seed';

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
            $this->error('Indica --tenant=<url|dominio> o --all.');
            $this->line('  Ejemplos:');
            $this->line('    php artisan tenant:db --tenant=https://cliente.test --migrate --seed');
            $this->line('    php artisan tenant:db --all --migrate');
            $this->line('    php artisan tenant:db --tenant=cliente.test --fresh --seed --force');
            return self::FAILURE;
        }

        if ($tenantOption !== null && $all) {
            $this->error('Usa solo --tenant= o --all, no ambos.');
            return self::FAILURE;
        }

        $create = $this->option('create');
        $migrate = $this->option('migrate');
        $fresh = $this->option('fresh');
        $seed = $this->option('seed');
        $seeder = $this->option('seeder');
        $force = $this->option('force');

        if (! $create && ! $migrate && ! $fresh) {
            $this->error('Indica al menos una acción: --create, --migrate o --fresh.');
            return self::FAILURE;
        }

        if ($fresh && ! $force && ! $this->confirm('¿Ejecutar migrate:fresh? Se borrarán todos los datos del tenant.', false)) {
            return self::SUCCESS;
        }

        $tenants = $this->resolveTenants($tenantOption, $all);
        if ($tenants->isEmpty()) {
            $this->error('No se encontraron tenants.');
            return self::FAILURE;
        }

        $this->info('Tenants a procesar: ' . $tenants->count());
        $failed = 0;

        foreach ($tenants as $tenant) {
            $label = $tenant->frontend_url ?? $tenant->domain ?? $tenant->db_database;
            $this->newLine();
            $this->info("--- Tenant: {$label} (BD: {$tenant->db_database}) ---");

            try {
                $this->runForTenant($tenant, $create, $migrate, $fresh, $seed, $seeder);
                $this->info("OK: {$label}");
            } catch (\Throwable $e) {
                $this->error("Error: " . $e->getMessage());
                if ($this->output->isVerbose()) {
                    $this->line($e->getTraceAsString());
                }
                $failed++;
            }
        }

        $this->newLine();
        if ($failed > 0) {
            $this->warn("Completado con {$failed} error(es).");
            return self::FAILURE;
        }
        $this->info('Todos los tenants procesados correctamente.');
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

    private function runForTenant(Tenant $tenant, bool $create, bool $migrate, bool $fresh, bool $seed, ?string $seeder): void
    {
        if ($create || $migrate || $fresh) {
            $this->ensureDatabaseExists($tenant);
        }

        $this->resolver->setTenantConnectionFromModel($tenant);

        if ($fresh) {
            $this->runMigrateFresh();
        } elseif ($migrate) {
            $this->runMigrate();
        }

        if ($seed || $seeder !== null) {
            $this->runSeed($seeder);
        }
    }

    private function ensureDatabaseExists(Tenant $tenant): void
    {
        $password = $tenant->db_password !== null && $tenant->db_password !== ''
            ? Crypt::decryptString($tenant->db_password)
            : '';

        $tempConfig = [
            'driver' => 'mysql',
            'host' => $tenant->db_host,
            'port' => $tenant->db_port,
            'database' => null,
            'username' => $tenant->db_username,
            'password' => $password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
        ];

        Config::set('database.connections.tenant_db_creator', $tempConfig);
        DB::purge('tenant_db_creator');
        DB::reconnect('tenant_db_creator');

        $name = str_replace('`', '``', $tenant->db_database);
        DB::connection('tenant_db_creator')->statement("CREATE DATABASE IF NOT EXISTS `{$name}`");
        $this->line("  BD existente o creada: {$tenant->db_database}");
    }

    private function runMigrate(): void
    {
        $this->line('  Ejecutando migraciones...');
        $exit = Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
        if ($exit !== 0) {
            throw new \RuntimeException('Error en migrate: ' . Artisan::output());
        }
        $this->line(trim(Artisan::output()));
    }

    private function runMigrateFresh(): void
    {
        $this->line('  Ejecutando migrate:fresh...');
        $exit = Artisan::call('migrate:fresh', [
            '--database' => 'tenant',
            '--path' => 'database/migrations',
            '--force' => true,
        ]);
        if ($exit !== 0) {
            throw new \RuntimeException('Error en migrate:fresh: ' . Artisan::output());
        }
        $this->line(trim(Artisan::output()));
    }

    private function runSeed(?string $seeder): void
    {
        $this->line('  Ejecutando seeders...');
        $params = [
            '--database' => 'tenant',
            '--force' => true,
        ];
        if ($seeder !== null && $seeder !== '') {
            $params['--class'] = $seeder;
        }
        $exit = Artisan::call('db:seed', $params);
        if ($exit !== 0) {
            throw new \RuntimeException('Error en db:seed: ' . Artisan::output());
        }
        $this->line(trim(Artisan::output()));
    }
}
