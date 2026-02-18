<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\UnitType\UnitType;
use App\Models\UnitType as EloquentUnitType;

class UnitTypeMapper
{
    public static function toDomain(EloquentUnitType $model): UnitType
    {
        return UnitType::fromPrimitives($model);
    }
}
