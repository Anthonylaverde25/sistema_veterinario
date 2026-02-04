<?php

namespace App\Infrastructure\Persistence\Mappers\Store;

use App\Domain\Entities\Stores\Store;
use App\Models\Store as EloquentStore;

class StoreMapper
{
    public static function toDomain(EloquentStore $store): Store
    {
        return Store::fromPrimitives($store);
    }

    public static function toEloquent(Store $store): EloquentStore
    {
        return $store->toModel();
    }
}
