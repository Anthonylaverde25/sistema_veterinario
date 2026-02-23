<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Family;

use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Domain\Entities\Family\Family;
use App\Domain\Interfaces\Family\FamilyRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\FamilyMapper;
use App\Models\Family as EloquentFamily;
use Illuminate\Database\Eloquent\Collection;

class EloquentFamilyRepositoryCrud implements FamilyRepositoryInterface
{


    public function index(): array
    {
        $families = EloquentFamily::forActiveCompany()->with('taxRates')->get();
        return $families->map(fn(EloquentFamily $family) => FamilyMapper::toDomain($family))->toArray();
    }
    public function show(int $id): ?Family
    {
        $eloquentFamily = EloquentFamily::with('taxRates')->find($id);
        return $eloquentFamily ? FamilyMapper::toDomain($eloquentFamily) : null;
    }
    public function create(Family $entity): Family
    {
        $eloquentFamily = EloquentFamily::create($entity->toPrimitives());

        if (!empty($entity->getTaxRateIds())) {
            $eloquentFamily->taxRates()->sync($entity->getTaxRateIds());
        }

        return FamilyMapper::toDomain($eloquentFamily->load('taxRates'));
    }

    public function update(Family $entity): Family
    {
        $eloquentFamily = EloquentFamily::findOrFail($entity->getId());
        $eloquentFamily->update($entity->toPrimitives());

        if ($entity->getTaxRateIds() !== null) {
            $eloquentFamily->taxRates()->sync($entity->getTaxRateIds());
        }

        return FamilyMapper::toDomain($eloquentFamily->load('taxRates'));
    }

    public function delete(int $id): bool
    {
        $eloquentFamily = EloquentFamily::findOrFail($id);
        return $eloquentFamily->delete();
    }


}
