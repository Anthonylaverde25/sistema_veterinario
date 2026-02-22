<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Entities\StockMovement\StockMovement as DomainStockMovement;
use App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\StockMovementMapper;
use App\Models\StockMovement as EloquentStockMovement;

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
}
