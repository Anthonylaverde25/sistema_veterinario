<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\TaxType;

use App\Domain\Entities\TaxType\TaxType;
use App\Models\TaxType as EloquentTaxType;

class TaxTypeMapper
{
    public static function toDomain(EloquentTaxType $model): TaxType
    {
        return TaxType::fromPrimitives($model);
    }

    public static function toEloquent(TaxType $entity): EloquentTaxType
    {
        return $entity->toEntity();
    }
}
