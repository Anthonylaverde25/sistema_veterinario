<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class CreateAdminDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:create-admin-database
                            {name? : Nombre de la base de datos admin (por defecto: panel-admin)}
                            {--force : Crear la BD aunque ya exista y ejecutar migraciones}';

    /**
     * The description of the console command.
     *
     * @var string
     */
    protected $description = 'Crea la base de datos del panel admin (independiente) con solo las tablas: migrations, tenants y tenant_admin_users';

    public function handle(): int
    {
        $name = $this->argument('name') ?? config('database.connections.admin.database', 'panel-admin');
        $name = trim($name);

        if ($name === '') {
            $this->error('El nombre de la base de datos no puede estar vacío.');
            return self::FAILURE;
        }

        $driver = config('database.connections.admin.driver', 'mysql');
        if ($driver !== 'mysql' && $driver !== 'mariadb') {
            $this->error('Este comando solo soporta MySQL/MariaDB. Conexión actual: ' . $driver);
            return self::FAILURE;
        }

        $baseConfig = config('database.connections.admin');
        $tempConnection = array_merge($baseConfig, ['database' => null]);

        Config::set('database.connections.temp_admin_creator', $tempConnection);

        try {
            DB::connection('temp_admin_creator')->getPdo();
        } catch (\Throwable $e) {
            $this->error('No se pudo conectar al servidor de base de datos: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->info("Creando base de datos: <comment>{$name}</comment>");

        try {
            DB::connection('temp_admin_creator')->statement("CREATE DATABASE IF NOT EXISTS `" . str_replace('`', '``', $name) . "`");
        } catch (\Throwable $e) {
            $this->error('Error al crear la base de datos: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->info("Base de datos <comment>{$name}</comment> creada o ya existente.");

        // Configurar la conexión admin para usar esta base de datos
        Config::set('database.connections.admin.database', $name);
        DB::purge('admin');
        DB::reconnect('admin');

        // Solo migraciones de la carpeta admin: tenants y tenant_admin_users (+ tabla migrations)
        $this->info('Ejecutando migraciones del panel admin (tenants, tenant_admin_users)...');
        $exit = Artisan::call('migrate', [
            '--database' => 'admin',
            '--path' => 'database/migrations/admin',
            '--force' => true,
        ]);

        if ($exit !== 0) {
            $this->error('Error al ejecutar migraciones del panel admin.');
            return self::FAILURE;
        }
        $this->line(Artisan::output());

        $this->newLine();
        $this->info("<fg=green>Base de datos admin listada.</>");
        $this->info("Configura en tu <comment>.env</comment>:");
        $this->line("  DB_ADMIN_DATABASE={$name}");
        $this->newLine();

        return self::SUCCESS;
    }
}
