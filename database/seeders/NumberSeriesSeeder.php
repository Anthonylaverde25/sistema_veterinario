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
        $companies = Company::all();
        $documentTypes = DocumentType::all();
        $currentYear = date('Y');

        foreach ($companies as $company) {
            foreach ($documentTypes as $docType) {
                // Determinar el prefijo de la serie según el tipo de documento
                $prefix = match ($docType->code) {
                    // Ventas
                    'INV' => 'INVV',
                    'DLV' => 'ALBV',
                    'QUO' => 'PREV',
                    'TKT' => 'TICK',
                    'CRN' => 'RECT',
                    'SDLV' => 'DEVL',
                    // Compras
                    'PINV' => 'INVC',
                    'PDLV' => 'ALBC',
                    'PORD' => 'PEDC',
                    'PRDLV' => 'DEVC',
                    'PQUO' => 'PREC',
                    default => 'GENR'
                };

                // Serie Principal
                NumberSeries::create([
                    'company_id' => $company->id,
                    'document_type_id' => $docType->id,
                    'serie' => $prefix,
                    'year' => $currentYear,
                    'current_number' => 0,
                    'terms' => 'Serie principal para '.$docType->name,
                ]);

                // Serie B - Solo para Facturas de Venta (Exportación o Especial)
                if ($docType->code === 'INV') {
                    NumberSeries::create([
                        'company_id' => $company->id,
                        'document_type_id' => $docType->id,
                        'serie' => 'INVE',
                        'year' => $currentYear,
                        'current_number' => 0,
                        'terms' => 'Serie de exportación para '.$docType->name,
                    ]);
                }
            }
        }

        $totalSeries = NumberSeries::count();
        $this->command->info("✅ Se crearon {$totalSeries} series de numeración con prefijos específicos (ALBV, INVV, etc.)");
    }
}
