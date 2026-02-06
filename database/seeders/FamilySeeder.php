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
            if (!$taxRate) {
                $taxRate = TaxRate::where('company_id', $company->id)->first();
            }

            if ($taxRate) {
                Family::firstOrCreate(
                    [
                        'company_id' => $company->id, // Add company_id here to ensure uniqueness per company if needed, or just relying on name? 
                        // firstOrCreate checks these attributes. 
                        // If I want multiple families with same name potentially in different companies? Yes.
                        'name' => 'Linea Blanca',
                    ],
                    [
                        'tax_rate_id' => $taxRate->id,
                        'percentage' => $taxRate->percentage,
                        'is_active' => true,
                    ]
                );

                Family::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'name' => 'Electrónica',
                    ],
                    [
                        'tax_rate_id' => $taxRate->id,
                        'percentage' => $taxRate->percentage,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
