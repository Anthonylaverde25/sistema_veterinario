<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = \App\Models\Company::all();
        $types = [
            'Peso' => 'physical',
            'Volumen' => 'physical',
            'Longitud' => 'physical',
            'Tiempo' => 'service',
            'Unidad/Conteo' => 'both',
        ];

        foreach ($companies as $company) {
            foreach ($types as $name => $applicability) {
                \App\Models\UnitType::firstOrCreate(
                    ['company_id' => $company->id, 'name' => $name],
                    ['is_active' => true, 'applicability' => $applicability]
                );
            }
        }
    }
}
