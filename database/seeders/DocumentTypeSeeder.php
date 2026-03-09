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
        $documentTypes = [
            // --- VENTAS (SALES) ---
            [
                'name' => 'Factura de Venta',
                'code' => 'INV',
                'description' => 'Documento fiscal que acredita la venta de productos o servicios',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => true,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Albarán de Venta',
                'code' => 'DLV',
                'description' => 'Documento de entrega que acompaña el envío de mercancía',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Remito',
                'code' => 'REM',
                'description' => 'Documento que certifica la entrega de mercancía',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Presupuesto',
                'code' => 'QUO',
                'description' => 'Documento que detalla el precio estimado de productos o servicios',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => false,
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Ticket',
                'code' => 'TKT',
                'description' => 'Comprobante simplificado de venta',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => true,
                    'requires_partner' => false,
                ],
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'name' => 'Factura Rectificativa',
                'code' => 'CRN',
                'description' => 'Documento que corrige o anula una factura previamente emitida',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'increment',
                    'is_financial' => true,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 6,
            ],
            [
                'name' => 'Albarán de Devolución',
                'code' => 'SDLV',
                'description' => 'Documento de devolución de mercancía de un cliente (entrada de stock)',
                'module' => 'SALES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'increment',
                    'is_financial' => false,
                    'requires_partner' => true,
                    'is_return' => true,
                ],
                'is_active' => true,
                'sort_order' => 7,
            ],

            // --- COMPRAS (PURCHASES) ---
            [
                'name' => 'Factura de Compra',
                'code' => 'PINV',
                'description' => 'Documento de cargo recibido de un proveedor',
                'module' => 'PURCHASES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'increment',
                    'is_financial' => true,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Albarán de Compra',
                'code' => 'PDLV',
                'description' => 'Documento de recepción de mercancía',
                'module' => 'PURCHASES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'increment',
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pedido de Compra',
                'code' => 'PORD',
                'description' => 'Formalización del encargo a un proveedor',
                'module' => 'PURCHASES',
                'settings' => [
                    'affects_stock' => false,
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Devolución a Proveedor',
                'code' => 'PRDLV',
                'description' => 'Documento de devolución de mercancía a un proveedor (salida de stock)',
                'module' => 'PURCHASES',
                'settings' => [
                    'affects_stock' => true,
                    'stock_direction' => 'decrement',
                    'is_financial' => false,
                    'requires_partner' => true,
                    'is_return' => true,
                ],
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Presupuesto de Compra',
                'code' => 'PQUO',
                'description' => 'Documento que detalla el precio estimado de productos o servicios de un proveedor',
                'module' => 'PURCHASES',
                'settings' => [
                    'affects_stock' => false,
                    'is_financial' => false,
                    'requires_partner' => true,
                ],
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($documentTypes as $documentType) {
            DocumentType::updateOrCreate(['code' => $documentType['code']], $documentType);
        }
    }
}
