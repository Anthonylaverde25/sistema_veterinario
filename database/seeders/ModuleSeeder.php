<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Seed the local module catalog and default company licenses.
     *
     * This seeder replicates the master module catalog locally and activates
     * all modules for Company 1 by default (matching the Landlord configuration).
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

        foreach ($modules as $moduleData) {
            Module::firstOrCreate(
                ['code' => $moduleData['code']],
                ['name' => $moduleData['name']]
            );
        }

        $this->command->info('✅ '.Module::count().' local modules seeded.');

        // Activate all modules for Company 1 (default full-access company)
        $company1 = Company::find(1);

        if ($company1 !== null) {
            $allModuleIds = Module::pluck('id')->toArray();
            $company1->modules()->syncWithoutDetaching($allModuleIds);
            $this->command->info('✅ All modules activated for Company 1.');
        }

        // Activate sales + pos for companies 2-5 (PLG demo)
        $salesPosIds = Module::whereIn('code', ['sales', 'pos'])->pluck('id')->toArray();
        $otherCompanies = Company::whereNotIn('id', [1])->get();

        foreach ($otherCompanies as $company) {
            $company->modules()->syncWithoutDetaching($salesPosIds);
        }

        if ($otherCompanies->isNotEmpty()) {
            $this->command->info("✅ Sales + POS activated for {$otherCompanies->count()} other companies.");
        }
    }
}
