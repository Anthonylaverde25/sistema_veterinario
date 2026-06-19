<?php

namespace App\Http\Controllers\Api\StockMovement;

use App\Application\StockMovement\UseCases\AdjustStockEntryUseCase;
use App\Application\StockMovement\UseCases\IndexAllStockMovementsUseCase;
use App\Application\StockMovement\UseCases\IndexStockMovementsUseCase;
use App\Application\StockMovement\UseCases\RegisterStockMovementUseCase;
use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockMovement\AdjustStockEntryRequest;
use App\Http\Requests\StockMovement\StoreStockMovementRequest;

class StockMovementController extends Controller
{
    public function __construct(
        private RegisterStockMovementUseCase $registerStockMovementUseCase,
        private AdjustStockEntryUseCase $adjustStockEntryUseCase,
        private IndexStockMovementsUseCase $indexStockMovementsUseCase,
        private IndexAllStockMovementsUseCase $indexAllStockMovementsUseCase
    ) {}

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
                    'type' => $movement->type->value,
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

    /**
     * Devuelve el historial de movimientos físicos de un artículo (con paginación).
     */
    public function index(int $itemId)
    {
        try {
            $perPage = request()->get('per_page', 15);
            $paginator = $this->indexStockMovementsUseCase->execute($itemId, (int) $perPage);

            return response()->json([
                'data' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Devuelve el historial global de todos los movimientos físicos (con paginación y filtros).
     */
    public function indexGlobal()
    {
        try {
            $perPage = request()->get('per_page', 15);
            $filters = [
                'item_id' => request()->get('item_id'),
                'partner_id' => request()->get('partner_id'),
                'start_date' => request()->get('start_date'),
                'end_date' => request()->get('end_date'),
            ];

            $paginator = $this->indexAllStockMovementsUseCase->execute($filters, (int) $perPage);

            return response()->json([
                'data' => $paginator->items(),
                'meta' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Ajuste manual de entrada de stock.
     * Solo permite entradas (type=entry). El user_id se toma del usuario autenticado.
     */
    public function adjustEntry(AdjustStockEntryRequest $request)
    {
        try {
            $validated = $request->validated();
            $serverNow = now();

            // Validar congruencia de fechas (tolerancia de 5 minutos)
            $clientTimestamp = \Carbon\Carbon::parse($validated['client_timestamp']);
            $diffInMinutes = abs($serverNow->diffInMinutes($clientTimestamp));

            if ($diffInMinutes > 5) {
                return response()->json([
                    'message' => 'La fecha del cliente difiere demasiado de la del servidor. Por favor, sincroniza tu reloj.',
                    'client_timestamp' => $clientTimestamp->toIso8601String(),
                    'server_timestamp' => $serverNow->toIso8601String(),
                    'diff_minutes' => $diffInMinutes,
                ], 422);
            }

            $movement = $this->adjustStockEntryUseCase->execute($validated);

            return response()->json([
                'message' => 'Entrada de stock registrada exitosamente',
                'movement' => [
                    'id' => $movement->id,
                    'item_id' => $movement->item_id,
                    'destination_store_id' => $movement->destination_store_id,
                    'quantity' => $movement->quantity,
                    'type' => $movement->type->value,
                    'reason' => $movement->reason,
                    'reference' => $movement->reference,
                    'notes' => $movement->notes,
                    'created_at' => $movement->created_at,
                ],
                'server_timestamp' => $serverNow->toIso8601String(),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
