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
            // Finanzas: Factura de Venta (INV)
            ['key' => 'draft', 'name' => 'Borrador', 'color' => 'default', 'icon' => 'loader', 'is_final' => false, 'sort_order' => 10],
            ['key' => 'issued', 'name' => 'Emitida', 'color' => 'primary', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 20],
            ['key' => 'partially_collected', 'name' => 'Parcialmente Cobrada', 'color' => 'warning', 'icon' => 'clock', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'collected', 'name' => 'Cobrada', 'color' => 'success', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 40],

            // Finanzas: Factura de Compra (PINV)
            ['key' => 'validated', 'name' => 'Validada', 'color' => 'primary', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 20],
            ['key' => 'partially_paid', 'name' => 'Parcialmente Pagada', 'color' => 'warning', 'icon' => 'clock', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'paid', 'name' => 'Pagada', 'color' => 'success', 'icon' => 'check-circle', 'is_final' => true, 'sort_order' => 40],

            // Logística: Albarán de Venta (DLV)
            ['key' => 'ready', 'name' => 'Listo para Preparar', 'color' => 'info', 'icon' => 'box', 'is_final' => false, 'sort_order' => 20],
            ['key' => 'shipped', 'name' => 'En Tránsito', 'color' => 'primary', 'icon' => 'truck', 'is_final' => false, 'sort_order' => 30],
            ['key' => 'delivered', 'name' => 'Entregado / Recibido', 'color' => 'success', 'icon' => 'check-square', 'is_final' => true, 'sort_order' => 40],

            // Finanzas/Logística compartido
            ['key' => 'invoiced', 'name' => 'Facturado', 'color' => 'secondary', 'icon' => 'file-text', 'is_final' => true, 'sort_order' => 50],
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

        // Asociaciones lógicas (Tipos -> IDs de Estados permitidos)
        $associations = [
            'INV' => [$statusIds['draft'], $statusIds['issued'], $statusIds['partially_collected'], $statusIds['collected'], $statusIds['cancelled']],
            'PINV' => [$statusIds['draft'], $statusIds['validated'], $statusIds['partially_paid'], $statusIds['paid'], $statusIds['cancelled']],
            'DLV' => [$statusIds['draft'], $statusIds['ready'], $statusIds['shipped'], $statusIds['delivered'], $statusIds['invoiced'], $statusIds['cancelled']],
            'RCPT' => [$statusIds['draft'], $statusIds['delivered'], $statusIds['invoiced'], $statusIds['cancelled']], // Asumiendo código RCPT o PDLV para recepción
            'PDLV' => [$statusIds['draft'], $statusIds['delivered'], $statusIds['invoiced'], $statusIds['cancelled']], // Alternativa para Albarán de compra
            'QUO' => [$statusIds['draft'], $statusIds['issued'], $statusIds['cancelled']],
            'PQUO' => [$statusIds['draft'], $statusIds['validated'], $statusIds['cancelled']],
        ];

        // Recorrer los tipos y sincronizar
        $documentTypes = DocumentType::all();
        foreach ($documentTypes as $type) {
            if (isset($associations[$type->code])) {
                $type->statuses()->sync($associations[$type->code]);
            } else {
                // Fallback razonable para tipos no mapeados explícitamente pero manejados en Seeders base
                $fallback = $type->module === 'PURCHASES' ?
                    [$statusIds['draft'], $statusIds['validated'], $statusIds['cancelled']] :
                    [$statusIds['draft'], $statusIds['issued'], $statusIds['cancelled']];
                $type->statuses()->sync($fallback);
            }
        }
    }
}
