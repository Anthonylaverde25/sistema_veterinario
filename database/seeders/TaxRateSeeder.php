<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\TaxType;
use App\Models\TaxRate;
use Illuminate\Database\Seeder;

class TaxRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Define default tax rates for each tax type code
        $defaultTaxRatesByType = [
            'vat' => [ // IVA
                ['name' => 'IVA 21%', 'percentage' => 21.00],
                ['name' => 'IVA 10%', 'percentage' => 10.00],
                ['name' => 'IVA 4%', 'percentage' => 4.00],
            ],
            'withholding' => [ // Retención
                ['name' => 'IRPF 15%', 'percentage' => 15.00],
                ['name' => 'IRPF 21%', 'percentage' => 21.00],
            ],
            'surcharge' => [ // Recargo de Equivalencia
                ['name' => 'RE 5.2%', 'percentage' => 5.20],
                ['name' => 'RE 1.4%', 'percentage' => 1.40],
                ['name' => 'RE 0.5%', 'percentage' => 0.50],
            ],
        ];

        $companies = Company::all();

        foreach ($companies as $company) {
            // Get all tax types for this company
            $taxTypes = TaxType::where('company_id', $company->id)->get();

            foreach ($taxTypes as $taxType) {
                // Check if there are default rates for this tax type code
                if (isset($defaultTaxRatesByType[$taxType->code])) {
                    $rates = $defaultTaxRatesByType[$taxType->code];

                    foreach ($rates as $rate) {
                        TaxRate::firstOrCreate(
                            [
                                'company_id' => $company->id,
                                'name' => $rate['name'],
                            ],
                            [
                                'tax_type_id' => $taxType->id,
                                'percentage' => $rate['percentage'],
                            ]
                        );
                    }
                }
            }
        }
    }
}
