<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\TaxType;
use Illuminate\Database\Seeder;

class TaxTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultTaxTypes = [
            [
                'name' => 'IVA',
                'code' => 'vat',
                'description' => 'Impuesto al Valor Agregado',
                'is_active' => true,
                'operation' => \App\Enums\TaxOperation::ADD,
            ],
            [
                'name' => 'Retención',
                'code' => 'withholding',
                'description' => 'Retención de Impuestos',
                'is_active' => true,
                'operation' => \App\Enums\TaxOperation::SUBTRACT,
            ],
            [
                'name' => 'Recargo',
                'code' => 'surcharge',
                'description' => 'Recargo de Equivalencia',
                'is_active' => true,
                'operation' => \App\Enums\TaxOperation::ADD,
            ],
        ];

        $companies = Company::all();

        foreach ($companies as $company) {
            foreach ($defaultTaxTypes as $taxType) {
                TaxType::firstOrCreate(
                    [
                        'company_id' => $company->id,
                        'code' => $taxType['code'],
                    ],
                    [
                        'name' => $taxType['name'],
                        'description' => $taxType['description'],
                        'is_active' => $taxType['is_active'],
                        'operation' => $taxType['operation'],
                    ]
                );
            }
        }
    }
}
