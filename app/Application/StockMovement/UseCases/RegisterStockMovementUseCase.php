<?php

namespace App\Application\StockMovement\UseCases;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Models\InventoryStock;
use Exception;
use Illuminate\Support\Facades\DB;

class RegisterStockMovementUseCase
{
    public function __construct(
        private StockMovementRepositoryInterface $repository
    ) {}

    /**
     * @throws Exception
     */
    public function execute(RegisterStockMovementData $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            // Check if item has serials
            $physicalProfile = DB::table('item_physical_profiles')->where('item_id', $data->item_id)->first();
            $hasSerials = $physicalProfile ? (bool) $physicalProfile->has_serials : false;

            // 1. Validate serials if it's EXIT or TRANSFER
            if ($hasSerials && in_array($data->type, [\App\Domain\Enums\StockMovementType::EXIT, \App\Domain\Enums\StockMovementType::TRANSFER])) {
                if (empty($data->serial_numbers)) {
                    throw new Exception('Debe ingresar los números de serie para el artículo.');
                }
                if (count($data->serial_numbers) !== (int) $data->quantity) {
                    throw new Exception('La cantidad de números de serie no coincide con la cantidad del movimiento.');
                }
            }

            // 2. Validate standard stock availability if is EXIT or TRANSFER
            if (in_array($data->type, [\App\Domain\Enums\StockMovementType::EXIT, \App\Domain\Enums\StockMovementType::TRANSFER])) {
                $this->validateStockAvailability($data->item_id, $data->source_store_id, $data->quantity, $data->batch_id);
            }

            // 3. Register the movement
            $entity = StockMovement::create($data);
            $movement = $this->repository->create($entity);

            // 4. Update inventory stock aggregates
            $this->updateInventory($data);

            // 5. Process serial numbers
            if ($hasSerials) {
                $eloquentMovement = \App\Models\StockMovement::findOrFail($movement->id);
                $this->processSerialNumbers($eloquentMovement, $data, $physicalProfile);
            }

            return $movement;
        });
    }

    private function processSerialNumbers(\App\Models\StockMovement $movement, RegisterStockMovementData $data, $physicalProfile): void
    {
        $type = $data->type;
        $originLineId = $data->origin_type === \App\Models\DocumentLine::class ? $data->origin_id : null;

        // CASE 1: ENTRY (Add new serials)
        if ($type === \App\Domain\Enums\StockMovementType::ENTRY) {
            $serialsToCreate = $data->serial_numbers ?? [];

            // If it's internal manufacturing (make) and no serials provided, auto-generate them
            if (empty($serialsToCreate) && $physicalProfile && $physicalProfile->procurement_type === 'make') {
                $serialsToCreate = \App\Application\StockMovement\Services\SerialGenerator::generate($data->item_id, (int) $data->quantity);
            }

            foreach ($serialsToCreate as $serialNum) {
                // Check if serial already exists for this item
                $itemSerial = \App\Models\ItemSerial::where('item_id', $data->item_id)
                    ->where('serial_number', $serialNum)
                    ->first();

                if ($itemSerial) {
                    if ($itemSerial->status !== 'sold') {
                        throw new Exception("El número de serie {$serialNum} ya está registrado y activo con estado '{$itemSerial->status}'.");
                    }

                    // Re-activate as under_review
                    $itemSerial->update([
                        'store_id' => $data->destination_store_id,
                        'status' => 'under_review',
                        'sale_line_id' => null, // clear previous sale association
                    ]);

                    // Register in item_serial_returns
                    if ($originLineId) {
                        $originLine = \App\Models\DocumentLine::find($originLineId);
                        $documentId = $originLine ? $originLine->document_id : null;

                        $lineMeta = $originLine ? $originLine->meta : null;
                        $metaArray = is_array($lineMeta) ? $lineMeta : json_decode((string) ($lineMeta ?? '{}'), true);
                        $serialComments = $metaArray['serial_comments'] ?? [];
                        $customerNote = $serialComments[$serialNum] ?? null;

                        if (empty($customerNote)) {
                            $customerNote = $originLine && $originLine->document ? $originLine->document->notes : null;
                        }

                        if ($documentId) {
                            \App\Models\ItemSerialReturn::create([
                                'item_serial_id' => $itemSerial->id,
                                'document_id' => $documentId,
                                'customer_notes' => $customerNote,
                                'is_processed' => false,
                            ]);
                        }
                    }
                } else {
                    $itemSerial = \App\Models\ItemSerial::create([
                        'item_id' => $data->item_id,
                        'batch_id' => $data->batch_id,
                        'serial_number' => $serialNum,
                        'store_id' => $data->destination_store_id,
                        'status' => 'available',
                        'purchase_line_id' => $originLineId,
                    ]);
                }

                $movement->serials()->attach($itemSerial->id);
            }
        }

        // CASE 2: EXIT (Consume serials)
        elseif ($type === \App\Domain\Enums\StockMovementType::EXIT) {
            foreach ($data->serial_numbers as $serialNum) {
                $itemSerial = \App\Models\ItemSerial::where('item_id', $data->item_id)
                    ->where('serial_number', $serialNum)
                    ->first();

                if (! $itemSerial) {
                    // "On-the-fly" registration: serial was physically present but not serialized in system
                    $itemSerial = \App\Models\ItemSerial::create([
                        'item_id' => $data->item_id,
                        'batch_id' => $data->batch_id,
                        'serial_number' => $serialNum,
                        'store_id' => null,
                        'status' => 'sold',
                        'sale_line_id' => $originLineId,
                    ]);
                } else {
                    // Standard verification
                    if ($itemSerial->status !== 'available' || $itemSerial->store_id !== $data->source_store_id) {
                        throw new Exception("El serial {$serialNum} no está disponible en este almacén.");
                    }

                    $itemSerial->update([
                        'status' => 'sold',
                        'store_id' => null,
                        'sale_line_id' => $originLineId,
                    ]);
                }

                $movement->serials()->attach($itemSerial->id);
            }
        }

        // CASE 3: TRANSFER (Relocate serials)
        elseif ($type === \App\Domain\Enums\StockMovementType::TRANSFER) {
            foreach ($data->serial_numbers as $serialNum) {
                $itemSerial = \App\Models\ItemSerial::where('item_id', $data->item_id)
                    ->where('serial_number', $serialNum)
                    ->first();

                if (! $itemSerial || $itemSerial->status !== 'available' || $itemSerial->store_id !== $data->source_store_id) {
                    throw new Exception("El serial {$serialNum} no está disponible en el almacén de origen para transferir.");
                }

                $itemSerial->update([
                    'store_id' => $data->destination_store_id,
                ]);

                $movement->serials()->attach($itemSerial->id);
            }
        }
    }

    private function validateStockAvailability(int $itemId, int $storeId, float $quantity, ?int $batchId = null): void
    {
        if ($batchId) {
            $stock = \App\Models\InventoryStockBatch::where('batch_id', $batchId)
                ->where('store_id', $storeId)
                ->first();

            if (! $stock || ($stock->quantity_on_hand - $stock->quantity_reserved) < $quantity) {
                throw new Exception('Stock insuficiente para el lote seleccionado en el almacén de origen.');
            }
        } else {
            $stock = InventoryStock::where('item_id', $itemId)
                ->where('store_id', $storeId)
                ->first();

            if (! $stock || ($stock->quantity_on_hand - $stock->quantity_reserved) < $quantity) {
                throw new Exception('Stock insuficiente en el almacén de origen para realizar esta operación.');
            }
        }
    }

    private function updateInventory(RegisterStockMovementData $data): void
    {
        // Salida (Restar del origen)
        if ($data->source_store_id) {
            // 1. Actualizar Stock Consolidado
            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $data->item_id, 'store_id' => $data->source_store_id],
                ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
            );
            $stock->decrement('quantity_on_hand', $data->quantity);

            // 2. Actualizar Stock por Lote (si aplica)
            if ($data->batch_id) {
                $batchStock = \App\Models\InventoryStockBatch::firstOrCreate(
                    ['batch_id' => $data->batch_id, 'store_id' => $data->source_store_id],
                    ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
                );
                $batchStock->decrement('quantity_on_hand', $data->quantity);
            }
        }

        // Entrada (Sumar al destino)
        if ($data->destination_store_id) {
            // 1. Actualizar Stock Consolidado
            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $data->item_id, 'store_id' => $data->destination_store_id],
                ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
            );
            $stock->increment('quantity_on_hand', $data->quantity);

            // 2. Actualizar Stock por Lote (si aplica)
            if ($data->batch_id) {
                $batchStock = \App\Models\InventoryStockBatch::firstOrCreate(
                    ['batch_id' => $data->batch_id, 'store_id' => $data->destination_store_id],
                    ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
                );
                $batchStock->increment('quantity_on_hand', $data->quantity);
            }
        }
    }
}
