<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Item\Item;
use App\Models\Item as EloquentItem;

class ItemMapper
{
    public static function toDomain(EloquentItem $model): Item
    {
        return Item::fromPrimitives($model);
    }
}
