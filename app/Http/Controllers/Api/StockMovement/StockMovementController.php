<?php

namespace App\Http\Controllers\Api\StockMovement;

use App\Application\StockMovement\UseCases\RegisterStockMovementUseCase;
use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockMovement\StoreStockMovementRequest;

class StockMovementController extends Controller
{
    public function __construct(
        private RegisterStockMovementUseCase $registerStockMovementUseCase
    ) {
    }

    public function store(StoreStockMovementRequest $request)
    {
        try {
            $validated = $request->validated();
            $validated['user_id'] = $request->user()->id;

            $data = RegisterStockMovementData::fromArray($validated);
            $movement = $this->registerStockMovementUseCase->execute($data);

            return response()->json([
                'message' => 'Movimiento de stock registrado exitosamente',
                'movement' => [
                    'id' => $movement->id,
                    'item_id' => $movement->item_id,
                    'source_store_id' => $movement->source_store_id,
                    'destination_store_id' => $movement->destination_store_id,
                    'quantity' => $movement->quantity,
                    'type' => $movement->type,
                    'reason' => $movement->reason,
                    'reference' => $movement->reference,
                    'notes' => $movement->notes,
                    'created_at' => $movement->created_at,
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
