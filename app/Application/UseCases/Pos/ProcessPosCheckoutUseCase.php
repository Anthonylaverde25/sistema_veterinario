<?php

namespace App\Application\UseCases\Pos;

use App\Application\Document\Services\DocumentService;
use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Enums\DocumentTypeCode;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProcessPosCheckoutUseCase
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    public function execute(array $data): Document
    {
        $user = Auth::user();
        $companyId = $user->active_company_id;

        // 1. Mapear líneas del carrito al formato de documentos
        $lines = array_map(function ($item) {
            // Buscamos los impuestos del item para el snapshot
            $taxRateIds = DB::table('item_tax_rates')
                ->where('item_id', $item['item_id'])
                ->pluck('tax_rate_id')
                ->toArray();

            return [
                'item_id' => $item['item_id'],
                'name' => Item::find($item['item_id'])->name, // Nombre para el snapshot de línea
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_percent' => 0, // POS simple por defecto
                'tax_rates' => $taxRateIds,
            ];
        }, $data['items']);

        // 2. Preparar el DTO para el servicio de documentos
        $documentData = new CreateDocumentData(
            company_id: $companyId,
            document_type_code: DocumentTypeCode::TICKET->value,
            item_type: 'product',
            partner_id: null, // Ticket simplificado no requiere partner
            issue_date: now()->format('Y-m-d'),
            lines: $lines,
            created_by: $user->id,
            status_key: 'issued', // El ticket nace emitido
            is_issued_flag: true,
            notes: $data['notes'] ?? 'POS Transaction',
            external_reference: 'POS-' . time(), // Referencia temporal para trazabilidad
        );

        // 3. Crear el documento usando el motor central del ERP
        return $this->documentService->create($documentData);
    }
}
