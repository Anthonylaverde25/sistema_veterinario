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
            UserSeeder::class,     // Luego crear usuarios con roles asignados
            CompanySeeder::class,  // Crear empresas con direcciones
        ]);
    }
}
