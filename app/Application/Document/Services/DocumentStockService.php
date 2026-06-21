<?php

namespace App\Application\Document\Services;

use App\Application\StockMovement\UseCases\RegisterStockMovementUseCase;
use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Enums\StockMovementType;
use App\Domain\Exceptions\InsufficientStockException;
use App\Enums\DocumentTypeCode;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DocumentStockService
{
    public function __construct(
        private readonly RegisterStockMovementUseCase $registerStockMovementUseCase
    ) {}

    /**
     * Handles stock movements when a document's status transitions.
     */
    public function handleStockImpact(Document $document, ?string $oldStatusKey = null): void
    {
        $newStatusKey = $document->status->key ?? 'draft';
        if ($newStatusKey === $oldStatusKey) {
            return;
        }

        $typeCode = $document->documentType->code;

        // Determine if stock should be affected
        $wasAffecting = $oldStatusKey ? $this->isStatusStockAffecting($typeCode, $oldStatusKey) : false;
        $isAffecting = $this->isStatusStockAffecting($typeCode, $newStatusKey);

        // Invoices and Tickets only affect stock if they have no predecessor Delivery Note
        if (in_array($typeCode, [DocumentTypeCode::INVOICE->value, DocumentTypeCode::TICKET->value], true)) {
            if ($this->hasPredecessorDeliveryNote($document)) {
                return;
            }
        }

        // Purchase Invoices only affect stock if they have no predecessor Purchase Delivery Note
        if ($typeCode === DocumentTypeCode::PURCHASE_INVOICE->value) {
            if ($this->hasPredecessorDeliveryNote($document)) {
                return;
            }
        }

        // Case 1: Status changed from non-affecting to affecting (Process normal impact)
        if (! $wasAffecting && $isAffecting) {
            $this->checkStockAvailability($document);
            $this->applyStockImpact($document, false);
        }
        // Case 2: Status changed to cancelled, and was previously affecting (Reverse impact)
        elseif ($wasAffecting && $newStatusKey === 'cancelled') {
            // Check if there is a Credit Note successor already handling the stock refund
            $hasCreditNoteSuccessor = $document->successors()
                ->whereHas('documentType', function ($query) {
                    $query->where('code', DocumentTypeCode::CREDIT_NOTE->value);
                })->exists();

            if ($hasCreditNoteSuccessor) {
                return;
            }

            $this->applyStockImpact($document, true);
        }
    }

    private function isStatusStockAffecting(string $typeCode, string $statusKey): bool
    {
        return match ($typeCode) {
            DocumentTypeCode::DELIVERY_NOTE->value => in_array($statusKey, ['shipped', 'delivered'], true),
            DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value => in_array($statusKey, ['received'], true),
            DocumentTypeCode::INVOICE->value,
            DocumentTypeCode::TICKET->value,
            DocumentTypeCode::PURCHASE_INVOICE->value,
            DocumentTypeCode::CREDIT_NOTE->value,
            DocumentTypeCode::PURCHASE_CREDIT_NOTE->value => in_array($statusKey, ['issued', 'collected', 'paid', 'partially_collected', 'partially_paid'], true),
            default => false,
        };
    }

    private function hasPredecessorDeliveryNote(Document $document): bool
    {
        return $document->predecessors()
            ->whereHas('documentType', function ($query) {
                $query->whereIn('code', [DocumentTypeCode::DELIVERY_NOTE->value, DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value]);
            })->exists();
    }

    private function applyStockImpact(Document $document, bool $isReverse): void
    {
        $typeCode = $document->documentType->code;
        $defaultStoreId = DB::table('company_settings')
            ->where('company_id', $document->company_id)
            ->value('default_store_id');

        $userId = Auth::id() ?? $document->created_by;

        /** @var \App\Models\DocumentLine $line */
        foreach ($document->lines as $line) {
            if (! $line->item_id) {
                continue;
            }

            // Only affect stock for physical items
            $item = DB::table('items')->where('id', $line->item_id)->first();
            if (! $item || $item->type !== 'physical') {
                continue;
            }

            // Determine store: line store, fallback to default company store
            $storeId = $line->store_id ?: $defaultStoreId;

            // For rectifications (credit notes), find the original warehouse if not set
            if ($typeCode === DocumentTypeCode::CREDIT_NOTE->value && ! $line->store_id && $line->source_line_id) {
                $originalLineStore = DB::table('document_lines')
                    ->where('id', $line->source_line_id)
                    ->value('store_id');
                if ($originalLineStore) {
                    $storeId = $originalLineStore;
                }
            }

            if (! $storeId) {
                continue;
            }

            $quantity = (float) $line->quantity;
            if ($quantity <= 0) {
                continue;
            }

            // Determine stock movement direction
            $movementType = $this->determineMovementType($typeCode, $isReverse);

            $sourceStoreId = null;
            $destinationStoreId = null;

            if ($movementType === StockMovementType::EXIT) {
                $sourceStoreId = $storeId;
            } else {
                $destinationStoreId = $storeId;
            }

            $reason = $isReverse
                ? 'Reversión por cancelación de '.($document->number_serie ?? $document->id)
                : 'Afectación automática por '.($document->number_serie ?? $document->id);

            // Auto-create or resolve batch if the item requires batches and none is specified
            $physicalProfile = DB::table('item_physical_profiles')->where('item_id', $line->item_id)->first();
            $hasBatches = $physicalProfile ? (bool) $physicalProfile->has_batches : false;
            $batchId = $line->batch_id;

            if ($hasBatches && ! $batchId) {
                if ($movementType === StockMovementType::ENTRY) {
                    $partnerId = $document->partner_id ? (int) $document->partner_id : null;
                    $internalBatchNumber = \App\Application\StockMovement\Services\BatchGenerator::generate(
                        (int) $line->item_id,
                        $partnerId
                    );

                    /** @var array|string|null $lineMeta */
                    $lineMeta = $line->meta;
                    $meta = is_array($lineMeta) ? $lineMeta : json_decode((string) ($lineMeta ?? '{}'), true);
                    $supplierBatchNumber = $meta['supplier_batch_number'] ?? null;
                    $manufacturedDate = $meta['manufactured_date'] ?? null;
                    $expiryDate = $meta['expiry_date'] ?? null;

                    $batch = \App\Models\Batch::create([
                        'item_id' => $line->item_id,
                        'internal_batch_number' => $internalBatchNumber,
                        'supplier_batch_number' => $supplierBatchNumber,
                        'partner_id' => $partnerId,
                        'manufactured_date' => $manufacturedDate,
                        'expiry_date' => $expiryDate,
                        'status' => 'active',
                        'attributes' => null,
                    ]);

                    $batchId = $batch->id;
                    $line->update(['batch_id' => $batchId]);
                } elseif ($movementType === StockMovementType::EXIT) {
                    $fefoBatch = DB::table('inventory_stock_batches')
                        ->join('batches', 'inventory_stock_batches.batch_id', '=', 'batches.id')
                        ->where('inventory_stock_batches.store_id', $storeId)
                        ->where('batches.item_id', $line->item_id)
                        ->whereRaw('inventory_stock_batches.quantity_on_hand - inventory_stock_batches.quantity_reserved >= ?', [$quantity])
                        ->orderBy('batches.expiry_date', 'asc')
                        ->orderBy('batches.id', 'asc')
                        ->select('batches.id')
                        ->first();

                    if ($fefoBatch) {
                        $batchId = $fefoBatch->id;
                        $line->update(['batch_id' => $batchId]);
                    } else {
                        $anyBatch = DB::table('inventory_stock_batches')
                            ->join('batches', 'inventory_stock_batches.batch_id', '=', 'batches.id')
                            ->where('inventory_stock_batches.store_id', $storeId)
                            ->where('batches.item_id', $line->item_id)
                            ->orderBy('batches.id', 'asc')
                            ->select('batches.id')
                            ->first();

                        if ($anyBatch) {
                            $batchId = $anyBatch->id;
                            $line->update(['batch_id' => $batchId]);
                        }
                    }
                }
            }

            $lineMeta = $line->meta;
            $meta = is_array($lineMeta) ? $lineMeta : json_decode((string) ($lineMeta ?? '{}'), true);
            $serialNumbers = $meta['serial_numbers'] ?? [];

            $movementData = new RegisterStockMovementData(
                item_id: $line->item_id,
                batch_id: $batchId,
                source_store_id: $sourceStoreId,
                destination_store_id: $destinationStoreId,
                quantity: $quantity,
                type: $movementType,
                reason: $reason,
                reference: $document->number_serie ?? (string) $document->id,
                user_id: $userId,
                notes: $document->notes,
                origin_type: \App\Models\DocumentLine::class,
                origin_id: $line->id,
                serial_numbers: $serialNumbers,
            );

            $this->registerStockMovementUseCase->execute($movementData);
        }
    }

    private function checkStockAvailability(Document $document): void
    {
        $typeCode = $document->documentType->code;
        $defaultStoreId = DB::table('company_settings')
            ->where('company_id', $document->company_id)
            ->value('default_store_id');

        $conflicts = [];
        $lineIndex = 0;

        /** @var \App\Models\DocumentLine $line */
        foreach ($document->lines as $line) {
            if (! $line->item_id) {
                $lineIndex++;

                continue;
            }

            // Only check physical items
            $item = DB::table('items')->where('id', $line->item_id)->first();
            if (! $item || $item->type !== 'physical') {
                $lineIndex++;

                continue;
            }

            // Determine store
            $storeId = $line->store_id ?: $defaultStoreId;

            // Determine if it's an EXIT movement
            $movementType = $this->determineMovementType($typeCode, false);
            if ($movementType !== StockMovementType::EXIT) {
                $lineIndex++;

                continue;
            }

            $quantity = (float) $line->quantity;
            if ($quantity <= 0) {
                $lineIndex++;

                continue;
            }

            // Get available stock in the target store
            if ($line->batch_id) {
                $stock = DB::table('inventory_stock_batches')
                    ->where('batch_id', $line->batch_id)
                    ->where('store_id', $storeId)
                    ->first();
            } else {
                $stock = DB::table('inventory_stock')
                    ->where('item_id', $line->item_id)
                    ->where('store_id', $storeId)
                    ->first();
            }

            $available = $stock ? ((float) $stock->quantity_on_hand - (float) $stock->quantity_reserved) : 0.0;

            $physicalProfile = DB::table('item_physical_profiles')->where('item_id', $line->item_id)->first();
            $hasSerials = $physicalProfile ? (bool) $physicalProfile->has_serials : false;

            if ($hasSerials) {
                $serialsAvailable = DB::table('item_serials')
                    ->where('item_id', $line->item_id)
                    ->where('store_id', $storeId)
                    ->where('status', 'available')
                    ->count();
                $available = min($available, (float) $serialsAvailable);
            }

            if ($available < $quantity) {
                // Fetch alternative stores with their available stock
                $alternatives = DB::table('inventory_stock')
                    ->join('stores', 'inventory_stock.store_id', '=', 'stores.id')
                    ->where('inventory_stock.item_id', $line->item_id)
                    ->where('stores.company_id', $document->company_id)
                    ->where('stores.is_active', true)
                    ->where('stores.id', '!=', $storeId)
                    ->select(
                        'stores.id as store_id',
                        'stores.name as name',
                        DB::raw('inventory_stock.quantity_on_hand - inventory_stock.quantity_reserved as available_stock')
                    )
                    ->get()
                    ->map(function ($row) use ($line, $hasSerials) {
                        $rowAvailable = (float) $row->available_stock;
                        if ($hasSerials) {
                            $rowSerials = DB::table('item_serials')
                                ->where('item_id', $line->item_id)
                                ->where('store_id', $row->store_id)
                                ->where('status', 'available')
                                ->count();
                            $rowAvailable = min($rowAvailable, (float) $rowSerials);
                        }

                        return [
                            'store_id' => $row->store_id,
                            'name' => $row->name,
                            'available_stock' => $rowAvailable,
                        ];
                    })
                    ->toArray();

                $targetStoreName = DB::table('stores')->where('id', $storeId)->value('name') ?? 'Por Defecto';

                $conflicts[] = [
                    'line_index' => $lineIndex,
                    'item_id' => $line->item_id,
                    'item_name' => $item->name,
                    'requested_quantity' => $quantity,
                    'store_id' => $storeId,
                    'store_name' => $targetStoreName,
                    'available_stock' => $available,
                    'alternative_stores' => $alternatives,
                ];
            }

            $lineIndex++;
        }

        if (! empty($conflicts)) {
            throw new InsufficientStockException($conflicts);
        }
    }

    private function determineMovementType(string $typeCode, bool $isReverse): StockMovementType
    {
        $isIncrement = match ($typeCode) {
            DocumentTypeCode::PURCHASE_DELIVERY_NOTE->value,
            DocumentTypeCode::PURCHASE_INVOICE->value,
            DocumentTypeCode::CREDIT_NOTE->value => true,

            DocumentTypeCode::DELIVERY_NOTE->value,
            DocumentTypeCode::INVOICE->value,
            DocumentTypeCode::TICKET->value,
            DocumentTypeCode::PURCHASE_CREDIT_NOTE->value => false,

            default => false,
        };

        if ($isReverse) {
            $isIncrement = ! $isIncrement;
        }

        return $isIncrement ? StockMovementType::ENTRY : StockMovementType::EXIT;
    }
}
