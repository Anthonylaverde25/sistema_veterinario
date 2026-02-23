<?php

namespace App\Application\StockMovement\UseCases;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement;
use App\Domain\Enums\StockMovementType;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Models\InventoryStock;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdjustStockEntryUseCase
{
    public function __construct(
        private StockMovementRepositoryInterface $repository
    ) {
    }

    /**
     * Registra un ajuste manual de entrada de stock.
     * Fuerza type=ENTRY, source_store_id=null y user_id del usuario autenticado.
     */
    public function execute(array $data): StockMovement
    {
        return DB::transaction(function () use ($data) {
            $movementData = new RegisterStockMovementData(
                item_id: $data['item_id'],
                source_store_id: null,
                destination_store_id: $data['destination_store_id'],
                quantity: (float) $data['quantity'],
                type: StockMovementType::ENTRY,
                reason: $data['reason'] ?? 'adjustment',
                reference: $data['reference'] ?? null,
                user_id: Auth::id(),
                notes: $data['notes'] ?? null,
            );

            // Registrar el movimiento
            $entity = StockMovement::create($movementData);
            $movement = $this->repository->create($entity);

            // Actualizar inventario (sumar al destino)
            $stock = InventoryStock::firstOrCreate(
                ['item_id' => $data['item_id'], 'store_id' => $data['destination_store_id']],
                ['quantity_on_hand' => 0, 'quantity_reserved' => 0]
            );
            $stock->increment('quantity_on_hand', (float) $data['quantity']);

            return $movement;
        });
    }
}
