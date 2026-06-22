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
        $otherCompanies = Company::whereIn('id', [2, 3, 4, 5])->get();

        foreach ($otherCompanies as $company) {
            $company->modules()->syncWithoutDetaching($salesPosIds);
        }

        if ($otherCompanies->isNotEmpty()) {
            $this->command->info("✅ Sales + POS activated for {$otherCompanies->count()} other companies (2-5).");
        }

        // Company 6: Only sales module
        $salesOnly = Module::where('code', 'sales')->pluck('id')->toArray();
        $company6 = Company::find(6);
        if ($company6 !== null) {
            $company6->modules()->syncWithoutDetaching($salesOnly);
            $this->command->info('✅ Only Sales activated for Company 6.');
        }

        // Company 7: Only purchases module
        $purchasesOnly = Module::where('code', 'purchases')->pluck('id')->toArray();
        $company7 = Company::find(7);
        if ($company7 !== null) {
            $company7->modules()->syncWithoutDetaching($purchasesOnly);
            $this->command->info('✅ Only Purchases activated for Company 7.');
        }
    }
}
