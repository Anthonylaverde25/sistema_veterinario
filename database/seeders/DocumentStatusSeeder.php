<?php

namespace Database\Seeders;

use App\Models\DocumentStatus;
use App\Models\DocumentType;
use Illuminate\Database\Seeder;

class DocumentStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            // Compartido: estado inicial
            ['key' => 'draft', 'name' => 'Borrador', 'color' => 'default', 'icon' => 'loader', 'is_final' => false, 'sort_order' => 10],

            // Finanzas: Facturas (INV / PINV)
            ['key' => 'approved', 'name' => 'Aprobada', 'color' => 'secondary', 'icon' => 'check', 'is_final' => false, 'sort_order' => 15],
            ['key' => 'issued', 'name' => 'Emitida', 'color' => 'primary', 'icon' => 'check-circle', 'is_final' => false, 'sort_order' => 20],
            ['key' => 'partially_collected', 'name' => 'Parcialmente Cobrada', 'color' => 'warning', 'icon' => 'clock', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'collected', 'name' => 'Cobrada', 'color' => 'success', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 40],
            ['key' => 'partially_paid', 'name' => 'Parcialmente Pagada', 'color' => 'warning', 'icon' => 'clock', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'paid', 'name' => 'Pagada', 'color' => 'success', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 40],

            // Logística: Albaranes (DLV / PDLV)
            ['key' => 'validated', 'name' => 'Validado', 'color' => 'info', 'icon' => 'clipboard-check', 'is_final' => false, 'sort_order' => 15],
            ['key' => 'pending_invoice', 'name' => 'Pendiente de Facturar', 'color' => 'warning', 'icon' => 'file-clock', 'is_final' => false, 'sort_order' => 45],
            ['key' => 'shipped', 'name' => 'En Tránsito', 'color' => 'primary', 'icon' => 'truck', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'delivered', 'name' => 'Entregado', 'color' => 'success', 'icon' => 'check-square', 'is_final' => true, 'sort_order' => 40],
            ['key' => 'received', 'name' => 'Recibido', 'color' => 'success', 'icon' => 'package-check', 'is_final' => true, 'sort_order' => 40],
            ['key' => 'ordered', 'name' => 'Pedido', 'color' => 'primary', 'icon' => 'shopping-cart', 'is_final' => true, 'sort_order' => 50],

            // Presupuestos (QUO / PQUO)
            ['key' => 'rejected', 'name' => 'Rechazado', 'color' => 'error', 'icon' => 'x-circle', 'is_final' => true, 'sort_order' => 80],

            // Compartidos
            ['key' => 'invoiced', 'name' => 'Facturado', 'color' => 'secondary', 'icon' => 'file-text', 'is_final' => true, 'sort_order' => 50],
            ['key' => 'converted', 'name' => 'Convertido', 'color' => 'info', 'icon' => 'refresh-cw', 'is_final' => true, 'sort_order' => 60],
            ['key' => 'partially_converted', 'name' => 'Parcialmente Convertido', 'color' => 'warning', 'icon' => 'refresh-cw', 'is_final' => false, 'sort_order' => 55],
            ['key' => 'cancelled', 'name' => 'Anulada / Cancelada', 'color' => 'error', 'icon' => 'x-circle', 'is_final' => true, 'sort_order' => 90],
        ];

        foreach ($statuses as $statusData) {
            DocumentStatus::firstOrCreate(
                ['key' => $statusData['key']],
                $statusData
            );
        }

        // Obtener los IDs guardados
        $statusIds = DocumentStatus::pluck('id', 'key');

        // Asociaciones: Tipos de documento → estados permitidos
        $associations = [
            // draft ↔ validated → issued → collected
            'INV' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['issued'] ?? null,
                $statusIds['partially_collected'] ?? null,
                $statusIds['collected'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),

            // draft ↔ validated → issued → paid
            'PINV' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['issued'] ?? null,
                $statusIds['partially_paid'] ?? null,
                $statusIds['paid'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),

            // draft ↔ validated → delivered → pending_invoice → invoiced
            'DLV' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['shipped'] ?? null,
                $statusIds['delivered'] ?? null,
                $statusIds['pending_invoice'] ?? null,
                $statusIds['partially_collected'] ?? null,
                $statusIds['invoiced'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),

            // draft ↔ validated → received → pending_invoice → invoiced
            'PDLV' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['received'] ?? null,
                $statusIds['pending_invoice'] ?? null,
                $statusIds['partially_paid'] ?? null,
                $statusIds['invoiced'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),

            'QUO' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['approved'] ?? null,
                $statusIds['rejected'] ?? null,
                $statusIds['partially_converted'] ?? null,
                $statusIds['converted'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),
            'PQUO' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['approved'] ?? null,
                $statusIds['rejected'] ?? null,
                $statusIds['partially_converted'] ?? null,
                $statusIds['converted'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),
            'SDLV' => array_values(array_filter([$statusIds['draft'] ?? null, $statusIds['delivered'] ?? null, $statusIds['invoiced'] ?? null, $statusIds['cancelled'] ?? null])),
            'PRDLV' => array_values(array_filter([$statusIds['draft'] ?? null, $statusIds['delivered'] ?? null, $statusIds['invoiced'] ?? null, $statusIds['cancelled'] ?? null])),
            'PORD' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['validated'] ?? null,
                $statusIds['ordered'] ?? null,
                $statusIds['partially_converted'] ?? null,
                $statusIds['converted'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),
            'TKT' => array_values(array_filter([
                $statusIds['draft'] ?? null,
                $statusIds['issued'] ?? null,
                $statusIds['collected'] ?? null,
                $statusIds['invoiced'] ?? null,
                $statusIds['cancelled'] ?? null,
            ])),
        ];

        $documentTypes = DocumentType::all();
        foreach ($documentTypes as $type) {
            if (isset($associations[$type->code])) {
                $type->statuses()->sync($associations[$type->code]);
            } else {
                $fallback = $type->module === 'PURCHASES'
                    ? array_values(array_filter([$statusIds['draft'] ?? null, $statusIds['validated'] ?? null, $statusIds['cancelled'] ?? null]))
                    : array_values(array_filter([$statusIds['draft'] ?? null, $statusIds['issued'] ?? null, $statusIds['cancelled'] ?? null]));
                $type->statuses()->sync($fallback);
            }
        }
    }
}
