<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement as DomainStockMovement;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\StockMovementMapper;
use App\Models\StockMovement as EloquentStockMovement;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentStockMovementRepository implements StockMovementRepositoryInterface
{
    public function create(RegisterStockMovementData $data): DomainStockMovement
    {
        $eloquent = EloquentStockMovement::create([
            'item_id' => $data->item_id,
            'source_store_id' => $data->source_store_id,
            'destination_store_id' => $data->destination_store_id,
            'quantity' => $data->quantity,
            'type' => $data->type,
            'reason' => $data->reason,
            'reference' => $data->reference,
            'user_id' => $data->user_id,
            'notes' => $data->notes,
        ]);

        return StockMovementMapper::toDomain($eloquent);
    }

    public function getByItemId(int $itemId, int $perPage = 15): LengthAwarePaginator
    {
        // Eloquent returns a length-aware paginator. We could map this to a Domain specific paginator 
        // if needed, but for typical API endpoints, returning Eloquent's paginator directly 
        // (after optionally transforming items via a Resource or Mapper) is common.
        // For now, we will return the Eloquent paginator, but the items within it could be 
        // transformed if the controller requires domain entities. Usually APIs use Eloquent models + Resources.
        return EloquentStockMovement::with([
            'sourceStore:id,name',
            'destinationStore:id,name',
            'user:id,name,email',
        ])
            ->where('item_id', $itemId)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }
}
