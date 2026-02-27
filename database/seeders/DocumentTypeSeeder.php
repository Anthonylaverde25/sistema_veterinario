<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $salesCat = DocumentType::where('code', 'INV')->exists() ? null : \App\Models\DocumentCategory::where('code', 'SALES')->first();
        $identCat = \App\Models\DocumentCategory::where('code', 'IDENTITY')->first();
        $prodCat = \App\Models\DocumentCategory::where('code', 'PRODUCTION')->first();

        $documentTypes = [
            // Documentos de Ventas/Comerciales
            [
                'name' => 'Factura',
                'code' => 'INV',
                'description' => 'Documento fiscal que acredita la venta de productos o servicios',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Albarán',
                'code' => 'DN',
                'description' => 'Documento de entrega que acompaña el envío de mercancía',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Presupuesto',
                'code' => 'QUO',
                'description' => 'Documento que detalla el precio estimado de productos o servicios',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Ticket',
                'code' => 'TKT',
                'description' => 'Comprobante simplificado de venta',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Factura Rectificativa',
                'code' => 'CRN',
                'description' => 'Documento que corrige o anula una factura previamente emitida',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Pedido',
                'code' => 'ORD',
                'description' => 'Documento que formaliza el encargo de productos o servicios',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Remito',
                'code' => 'REM',
                'description' => 'Documento que certifica la entrega de mercancía (usado en Latinoamérica)',
                'document_category_id' => $salesCat->id ?? null,
                'is_active' => true,
                'sort_order' => 7,
            ],

            // Documentos de Identidad
            [
                'name' => 'DNI',
                'code' => 'DNI',
                'description' => 'Documento Nacional de Identidad',
                'document_category_id' => $identCat->id ?? null,
                'is_active' => true,
                'sort_order' => 1,
            ],

            // Documentos de Producción
            [
                'name' => 'Reporte de Producción',
                'code' => 'PROD_RPT',
                'description' => 'Informe detallado del proceso productivo',
                'document_category_id' => $prodCat->id ?? null,
                'is_active' => true,
                'sort_order' => 1,
            ],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::create($documentType);
        }
    }
}
