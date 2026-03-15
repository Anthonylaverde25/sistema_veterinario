<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\FileType;
use Illuminate\Database\Seeder;

class FileTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::all();

        foreach ($companies as $company) {
            $types = [
                ['name' => 'Reporte de Productividad', 'description' => 'Reportes e informes sobre métricas.'],
                ['name' => 'Instructivo General', 'description' => 'Manuales y documentación oficial.'],
                ['name' => 'Incidencia Operativa', 'description' => 'Problemas técnicos o quejas formales.'],
                ['name' => 'Auditoría o Revisión', 'description' => 'Revisiones de procesos o finanzas.'],
            ];

            foreach ($types as $type) {
                FileType::firstOrCreate([
                    'company_id' => $company->id,
                    'name' => $type['name'],
                ], [
                    'description' => $type['description'],
                    'is_active' => true,
                ]);
            }
        }
    }
}
