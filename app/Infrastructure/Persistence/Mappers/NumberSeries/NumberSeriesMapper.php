<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\NumberSeries;

use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Domain\Entities\NumberSeries\NumberSeries;
use App\Models\NumberSeries as EloquentNumberSeries;

class NumberSeriesMapper
{
    public static function toDomain(EloquentNumberSeries $model): NumberSeries
    {
        return NumberSeries::fromPrimitives(
            $model,
            $model->relationLoaded('documentType') && $model->documentType
            ? DocumentType::fromPrimitives($model->documentType)
            : null
        );
    }

    public static function toEloquent(NumberSeries $entity): EloquentNumberSeries
    {
        return $entity->toEntity();
    }
}
