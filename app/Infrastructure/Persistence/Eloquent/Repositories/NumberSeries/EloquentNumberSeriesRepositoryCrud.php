<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\NumberSeries;

use App\Domain\Entities\NumberSeries\NumberSeries;
use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\NumberSeries\NumberSeriesMapper;
use App\Models\Company as EloquentCompany;
use App\Models\NumberSeries as EloquentNumberSeries;

class EloquentNumberSeriesRepositoryCrud implements NumberSeriesRepositoryInterface
{
    public function index(?string $documentTypeCode = null): array
    {
        $query = EloquentNumberSeries::forActiveCompany()->with('documentType');

        if ($documentTypeCode) {
            $query->whereHas('documentType', function ($q) use ($documentTypeCode) {
                $q->where('code', $documentTypeCode);
            });
        }

        $series = $query->paginate(15);

        return $series->map(fn (EloquentNumberSeries $serie) => NumberSeriesMapper::toDomain($serie))->toArray();
    }

    public function show(int $id): NumberSeries
    {
        $serie = EloquentNumberSeries::with('documentType')->findOrFail($id);

        return NumberSeriesMapper::toDomain($serie);
    }

    public function create(NumberSeries $numberSeries): NumberSeries
    {
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();
        $eloquentModel = $activeCompany->numberSeries()->create(
            $numberSeries->toPrimitives()
        );

        return NumberSeriesMapper::toDomain($eloquentModel);
    }

    public function update(NumberSeries $numberSeries): NumberSeries
    {
        $eloquentModel = EloquentNumberSeries::findOrFail($numberSeries->getId());
        $eloquentModel->update($numberSeries->toPrimitives());

        return NumberSeriesMapper::toDomain($eloquentModel);
    }

    public function delete(int $id): bool
    {
        $eloquentModel = EloquentNumberSeries::findOrFail($id);

        return $eloquentModel->delete();
    }
}
