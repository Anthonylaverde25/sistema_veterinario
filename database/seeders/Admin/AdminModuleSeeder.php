<?php

namespace Database\Seeders\Admin;

use App\Models\Admin\Module;
use Illuminate\Database\Seeder;

class AdminModuleSeeder extends Seeder
{
    /**
     * Seed the master module catalog in the Landlord (admin) database.
     */
    public function run(): void
    {
        $modules = [
            ['code' => 'sales', 'name' => 'Ventas'],
            ['code' => 'purchases', 'name' => 'Compras'],
            ['code' => 'pos', 'name' => 'Punto de Venta'],
            ['code' => 'inventory', 'name' => 'Inventario'],
            ['code' => 'hr', 'name' => 'Recursos Humanos'],
        ];

        foreach ($modules as $module) {
            Module::firstOrCreate(
                ['code' => $module['code']],
                ['name' => $module['name'], 'is_active' => true]
            );
        }

        $this->command->info('✅ Admin: '.Module::count().' master modules seeded.');
    }
}
