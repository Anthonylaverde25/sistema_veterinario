<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,     // Primero crear roles
            CompanySeeder::class,  // Luego crear empresas con direcciones
            UserSeeder::class,     // Luego crear usuarios con roles asignados y asociados a empresas
            PaymentMethodSeeder::class, // Métodos de pago para las empresas
        ]);
    }
}
