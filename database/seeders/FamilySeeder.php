<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Family;
use App\Models\TaxRate;
use Illuminate\Database\Seeder;

class FamilySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            // Find a tax rate to associate (e.g., IVA 21%)
            $taxRate = TaxRate::where('company_id', $company->id)
                ->where('name', 'like', '%IVA 21%')
                ->first();

            // If no specific tax rate found, take any or skip
            if (! $taxRate) {
                $taxRate = TaxRate::where('company_id', $company->id)->first();
            }

            if ($taxRate) {
                // Create Linea Blanca
                $family1 = Family::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'name' => 'Linea Blanca',
                    ],
                    [
                        'percentage' => $taxRate->percentage,
                        'is_active' => true,
                    ]
                );

                // Attach tax rate if not already attached
                if ($family1->taxRates()->where('tax_rate_id', $taxRate->id)->doesntExist()) {
                    $family1->taxRates()->attach($taxRate->id);
                }

                // Create Electrónica
                $family2 = Family::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'name' => 'Electrónica',
                    ],
                    [
                        'percentage' => $taxRate->percentage,
                        'is_active' => true,
                    ]
                );

                // Attach tax rate if not already attached
                if ($family2->taxRates()->where('tax_rate_id', $taxRate->id)->doesntExist()) {
                    $family2->taxRates()->attach($taxRate->id);
                }
            }
        }
    }
}
