<?php

namespace App\Application\Pos\UseCases;

use App\Application\Document\UseCases\RecordPaymentUseCase;
use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Application\Document\Services\DocumentService;
use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Events\DocumentCreated;
use Illuminate\Support\Facades\Auth;

class ProcessPosCheckoutUseCase
{
    public function __construct(
        private readonly DocumentService $documentService,
        private readonly ItemRepositoryInterface $itemRepository,
        private readonly RecordPaymentUseCase $recordPaymentUseCase
    ) {
    }

    public function execute(array $data): Document
    {
        $user = Auth::user();
        $companyId = $user->active_company_id;

        // 1. Obtener IDs únicos de ítems del carrito
        $itemIds = array_unique(array_column($data['items'], 'item_id'));

        // 2. Cargar todas las entidades de ítem en una sola consulta
        $items = $this->itemRepository->findManyByIds($itemIds);
        $itemsMap = collect($items)->keyBy(fn($item) => $item->getId());

        // 3. Mapear líneas del carrito al formato de documentos usando las entidades cargadas
        $lines = array_map(function ($cartItem) use ($itemsMap) {
            $itemId = $cartItem['item_id'];
            $itemEntity = $itemsMap->get($itemId);

            if (!$itemEntity) {
                throw new \InvalidArgumentException("Item ID {$itemId} not found in catalog.");
            }

            // Extraer IDs de impuestos desde la entidad (Domain Entity Item)
            $taxRateIds = $itemEntity->getRawTaxRateIds();

            return [
                'item_id' => $itemId,
                'name' => $itemEntity->getName(), // Snapshot de nombre desde el dominio
                'quantity' => $cartItem['quantity'],
                'unit_price' => $cartItem['unit_price'],
                'discount_percent' => $cartItem['discount_percent'] ?? 0,
                'tax_rates' => $taxRateIds,
            ];
        }, $data['items']);

        // 4. Preparar el DTO para el servicio de documentos
        $documentData = new CreateDocumentData(
            company_id: $companyId,
            document_type_code: $data['document_type_code'] ?? DocumentTypeCode::TICKET->value,
            item_type: 'product',
            partner_id: $data['partner_id'] ?? null,
            issue_date: now()->format('Y-m-d'),
            lines: $lines,
            created_by: $user->id,
            number_series_id: $data['number_series_id'] ?? null,
            status_key: 'issued',
            is_issued_flag: true,
            notes: $data['notes'] ?? 'POS Transaction',
            external_reference: 'POS-' . time(),
        );

        // 5. Crear el documento usando el motor central del ERP
        $document = $this->documentService->create($documentData);

        // 6. Registrar el pago automático para el Ticket del POS
        $paymentData = new CreatePaymentData(
            amount: $document->getTotal(),
            payment_date: now()->toDateString(),
            payment_method_id: $data['payment_method_id'],
            reference: 'POS Ticket Payment',
            notes: 'Cobro automático desde terminal POS.'
        );

        $this->recordPaymentUseCase->execute($document->getId(), $paymentData);

        // 7. Emitir evento Real-time para sincronización con otros frontends (ERP)
        broadcast(new DocumentCreated($document));

        return $document;
    }
}
