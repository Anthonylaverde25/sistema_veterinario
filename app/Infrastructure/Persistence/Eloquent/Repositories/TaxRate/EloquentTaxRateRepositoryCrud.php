<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\TaxRate;

use App\Domain\Entities\TaxRate\TaxRate;
use App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\TaxRate\TaxRateMapper;
use App\Models\Company as EloquentCompany;
use App\Models\TaxRate as EloquentTaxRate;

class EloquentTaxRateRepositoryCrud implements TaxRateRepositoryInterface
{
    public function index(): array
    {
        $taxRates = EloquentTaxRate::forActiveCompany()->with('taxType')->paginate(15);

        return $taxRates->map(fn (EloquentTaxRate $taxRate) => TaxRateMapper::toDomain($taxRate))->toArray();
    }

    public function findByIds(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        $taxRates = EloquentTaxRate::forActiveCompany()
            ->whereIn('id', array_unique($ids))
            ->with('taxType')
            ->get();

        return $taxRates->map(fn (EloquentTaxRate $taxRate) => TaxRateMapper::toDomain($taxRate))->toArray();
    }

    public function show(int $id): TaxRate
    {
        $taxRate = EloquentTaxRate::with('taxType')->findOrFail($id);

        return TaxRateMapper::toDomain($taxRate);
    }

    public function create(TaxRate $taxRate): TaxRate
    {
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();
        $eloquentModel = $activeCompany->taxRates()->create(
            $taxRate->toPrimitives()
        );

        return TaxRateMapper::toDomain($eloquentModel);
    }

    public function update(TaxRate $taxRate): TaxRate
    {
        $eloquentModel = EloquentTaxRate::findOrFail($taxRate->getId());
        $eloquentModel->update($taxRate->toPrimitives());

        return TaxRateMapper::toDomain($eloquentModel);
    }

    public function delete(int $id): bool
    {
        $eloquentModel = EloquentTaxRate::findOrFail($id);

        return $eloquentModel->delete();
    }
}
