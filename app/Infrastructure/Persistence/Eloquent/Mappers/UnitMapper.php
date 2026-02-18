<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Unit\Unit;
use App\Models\Unit as EloquentUnit;

class UnitMapper
{
    public static function toDomain(EloquentUnit $model): Unit
    {
        return Unit::fromPrimitives($model);
    }
}
