<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Batch\Batch as DomainBatch;
use App\Models\Batch as EloquentBatch;

class BatchMapper
{
    public static function toDomain(EloquentBatch $eloquent): DomainBatch
    {
        /** @var mixed $item */
        $item = $eloquent->item;

        /** @var \App\Models\Partner|null $partner */
        $partner = $eloquent->partner;

        return new DomainBatch(
            id: $eloquent->id,
            item_id: $eloquent->item_id,
            internal_batch_number: $eloquent->internal_batch_number,
            supplier_batch_number: $eloquent->supplier_batch_number,
            partner_id: $eloquent->partner_id,
            manufactured_date: $eloquent->manufactured_date?->toDateString(),
            expiry_date: $eloquent->expiry_date?->toDateString(),
            status: $eloquent->status,
            attributes: $eloquent->attributes,
            created_at: $eloquent->created_at?->toDateTimeString(),
            updated_at: $eloquent->updated_at?->toDateTimeString(),
            item_name: $item?->name,
            item_sku: $item?->sku,
            current_stock: (float) ($eloquent->current_stock ?? 0.0),
            partner_name: $partner?->name,
            item_procurement_type: $item && $item->physicalProfile ? $item->physicalProfile->procurement_type : 'buy',
        );
    }
}
