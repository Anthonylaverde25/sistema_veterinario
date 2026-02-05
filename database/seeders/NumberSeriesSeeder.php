<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use Illuminate\Database\Seeder;

class NumberSeriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todas las companies y types de documentos
        $companies = Company::all();
        $documentTypes = DocumentType::all();

        $currentYear = date('Y');

        // Para cada empresa crear series de numeración
        foreach ($companies as $company) {
            // Para tipos de documentos de ventas, crear series A, B, C
            $salesTypes = $documentTypes->where('category', 'sales');

            foreach ($salesTypes as $docType) {
                // Serie A - Principal
                NumberSeries::create([
                    'company_id' => $company->id,
                    'document_type_id' => $docType->id,
                    'serie' => 'A',
                    'year' => $currentYear,
                    'current_number' => 0,
                    'terms' => 'Serie principal para ' . $docType->name,
                ]);

                // Serie B - Secundaria (solo para algunos tipos)
                if (in_array($docType->code, ['INV', 'QUO', 'ORD'])) {
                    NumberSeries::create([
                        'company_id' => $company->id,
                        'document_type_id' => $docType->id,
                        'serie' => 'B',
                        'year' => $currentYear,
                        'current_number' => 0,
                        'terms' => 'Serie secundaria para ' . $docType->name,
                    ]);
                }

                // Serie C - Exportación (solo para facturas)
                if ($docType->code === 'INV') {
                    NumberSeries::create([
                        'company_id' => $company->id,
                        'document_type_id' => $docType->id,
                        'serie' => 'C',
                        'year' => $currentYear,
                        'current_number' => 0,
                        'terms' => 'Serie de exportación para ' . $docType->name,
                    ]);
                }
            }

            // Para documentos de producción, crear serie PROD
            $productionTypes = $documentTypes->where('category', 'production');

            foreach ($productionTypes as $docType) {
                NumberSeries::create([
                    'company_id' => $company->id,
                    'document_type_id' => $docType->id,
                    'serie' => 'PROD',
                    'year' => $currentYear,
                    'current_number' => 0,
                    'terms' => 'Serie de producción',
                ]);
            }
        }

        $totalSeries = NumberSeries::count();
        $this->command->info("✅ Se crearon {$totalSeries} series de numeración para {$companies->count()} empresas");

        // Mostrar resumen por empresa
        foreach ($companies as $company) {
            $seriesCount = $company->numberSeries()->count();
            $this->command->info("   📊 {$company->name}: {$seriesCount} series");
        }
    }
}
