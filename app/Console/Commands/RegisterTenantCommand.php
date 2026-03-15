<?php

namespace App\Console\Commands;

use App\Models\Admin\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;

class RegisterTenantCommand extends Command
{
    protected $signature = 'tenant:register';

    protected $description = 'Registra un nuevo tenant en la base de datos admin';

    public function handle(): int
    {
        $this->info('Registro de nuevo tenant (usa la conexión admin).');
        $this->newLine();

        $name = $this->ask('Nombre del tenant');
        $domain = $this->ask('Dominio del API (ej. api.cliente.test)');
        $frontendUrl = $this->ask('URL del frontend (ej. https://cliente.test o http://localhost:3000)', '');
        $dbHost = $this->ask('DB Host', '127.0.0.1');
        $dbPort = (int) $this->ask('DB Puerto', '3306');
        $dbDatabase = $this->ask('Nombre de la base de datos del tenant');
        $dbUsername = $this->ask('DB Usuario');
        $dbPassword = $this->secret('DB Contraseña (vacío para dejar en blanco)');

        if (trim($name ?? '') === '' || trim($domain ?? '') === '' || trim($dbDatabase ?? '') === '') {
            $this->error('Nombre, dominio y nombre de BD son obligatorios.');

            return self::FAILURE;
        }

        $data = [
            'name' => trim($name),
            'domain' => trim($domain),
            'frontend_url' => $frontendUrl !== null && trim($frontendUrl) !== '' ? trim($frontendUrl) : null,
            'db_host' => trim($dbHost),
            'db_port' => $dbPort,
            'db_database' => trim($dbDatabase),
            'db_username' => trim($dbUsername),
            'db_password' => $dbPassword !== null && $dbPassword !== '' ? Crypt::encryptString($dbPassword) : null,
            'modules' => null,
            'theme' => null,
        ];

        try {
            Tenant::create($data);
        } catch (\Throwable $e) {
            $this->error('Error al registrar el tenant: '.$e->getMessage());

            return self::FAILURE;
        }

        $this->info('Tenant registrado correctamente.');

        return self::SUCCESS;
    }
}
