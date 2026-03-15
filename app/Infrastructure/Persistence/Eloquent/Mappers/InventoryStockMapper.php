<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\InventoryStock\InventoryStock;
use App\Models\InventoryStock as EloquentInventoryStock;

class InventoryStockMapper
{
    public static function toDomain(EloquentInventoryStock $model): InventoryStock
    {
        return InventoryStock::fromPrimitives($model);
    }
}
