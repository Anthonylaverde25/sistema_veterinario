<?php

namespace App\Application\StockMovement\UseCases;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Models\InventoryStock;
use Illuminate\Support\Facades\DB;
use Exception;

class RegisterStockMovementUseCase
{
    public function __construct(
        private StockMovementRepositoryInterface $repository
    ) {
    }

    /**
     * @throws Exception
     */
    public function execute(RegisterStockMovementData $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            // 1. Validar existencias si es salida o transferencia
            if (in_array($data->type, [\App\Domain\Enums\StockMovementType::EXIT , \App\Domain\Enums\StockMovementType::TRANSFER])) {
                $this->validateStockAvailability($data->item_id, $data->source_store_id, $data->quantity);
            }

            // 2. Registrar el movimiento
            $entity = StockMovement::create($data);
            $movement = $this->repository->create($entity);

            // 3. Actualizar inventario
            $this->updateInventory($data);

            return $movement;
        });
    }

    private function validateStockAvailability(int $itemId, int $storeId, float $quantity): void
    {
        $stock = InventoryStock::where('item_id', $itemId)
            ->where('store_id', $storeId)
            ->first();

        if (!$stock || ($stock->quantity_on_hand - $stock->quantity_reserved) < $quantity) {
            throw new Exception("Stock insuficiente en el almacén de origen para realizar esta operación.");
        }
    }

    private function updateInventory(RegisterStockMovementData $data): void
    {
        // Salida (Restar del origen)
        if ($data->source_store_id) {
            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $data->item_id, 'store_id' => $data->source_store_id],
                ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
            );
            $stock->decrement('quantity_on_hand', $data->quantity);
        }

        // Entrada (Sumar al destino)
        if ($data->destination_store_id) {
            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $data->item_id, 'store_id' => $data->destination_store_id],
                ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
            );
            $stock->increment('quantity_on_hand', $data->quantity);
        }
    }
}
