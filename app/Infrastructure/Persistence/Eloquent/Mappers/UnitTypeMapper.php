<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\UnitType\UnitType;
use App\Models\UnitType as EloquentUnitType;
use App\Infrastructure\Persistence\Eloquent\Mappers\UnitMapper;

class UnitTypeMapper
{
    public static function toDomain(EloquentUnitType $model): UnitType
    {
        $units = null;
        if ($model->relationLoaded('units')) {
            $units = $model->units
                ->map(fn($unit) => UnitMapper::toDomain($unit))
                ->all();
        }

        return UnitType::fromPrimitives($model, $units);
    }
}
