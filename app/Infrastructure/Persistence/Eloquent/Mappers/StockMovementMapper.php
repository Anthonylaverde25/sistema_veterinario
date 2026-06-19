<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\StockMovement\StockMovement as DomainStockMovement;
use App\Models\StockMovement as EloquentStockMovement;

class StockMovementMapper
{
    public static function toDomain(EloquentStockMovement $eloquent): DomainStockMovement
    {
        return new DomainStockMovement(
            id: $eloquent->id,
            item_id: $eloquent->item_id,
            batch_id: $eloquent->batch_id,
            source_store_id: $eloquent->source_store_id,
            destination_store_id: $eloquent->destination_store_id,
            quantity: (float) $eloquent->quantity,
            type: $eloquent->type,
            reason: $eloquent->reason,
            reference: $eloquent->reference,
            user_id: $eloquent->user_id,
            notes: $eloquent->notes,
            origin_type: $eloquent->origin_type,
            origin_id: $eloquent->origin_id,
            created_at: $eloquent->created_at?->toDateTimeString(),
        );
    }
}
