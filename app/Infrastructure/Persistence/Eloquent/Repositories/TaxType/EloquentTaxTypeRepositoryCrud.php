<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\TaxType;

use App\Domain\Entities\TaxType\TaxType;
use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\TaxType\TaxTypeMapper;
use App\Models\Company as EloquentCompany;
use App\Models\TaxType as EloquentTaxType;

class EloquentTaxTypeRepositoryCrud implements TaxTypeRepositoryInterface
{
    public function index(): array
    {
        $taxTypes = EloquentTaxType::forActiveCompany()->paginate(15);

        return $taxTypes->map(fn (EloquentTaxType $taxType) => TaxTypeMapper::toDomain($taxType))->toArray();
    }

    public function show(int $id): TaxType
    {
        $taxType = EloquentTaxType::findOrFail($id);

        return TaxTypeMapper::toDomain($taxType);
    }

    public function create(TaxType $taxType): TaxType
    {
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();
        $eloquentModel = $activeCompany->taxTypes()->create(
            $taxType->toPrimitives()
        );

        return TaxTypeMapper::toDomain($eloquentModel);
    }

    public function update(TaxType $taxType): TaxType
    {
        $eloquentModel = EloquentTaxType::findOrFail($taxType->getId());
        $eloquentModel->update($taxType->toPrimitives());

        return TaxTypeMapper::toDomain($eloquentModel);
    }

    public function delete(int $id): bool
    {
        $eloquentModel = EloquentTaxType::findOrFail($id);

        return $eloquentModel->delete();
    }
}
