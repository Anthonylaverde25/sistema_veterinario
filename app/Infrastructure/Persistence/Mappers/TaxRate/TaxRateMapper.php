<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\TaxRate;

use App\Domain\Entities\TaxRate\TaxRate;
use App\Models\TaxRate as EloquentTaxRate;

class TaxRateMapper
{
    public static function toDomain(EloquentTaxRate $model): TaxRate
    {
        return TaxRate::fromPrimitives($model);
    }

    public static function toEloquent(TaxRate $entity): EloquentTaxRate
    {
        return $entity->toEntity();
    }
}
