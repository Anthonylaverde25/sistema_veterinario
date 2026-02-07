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
    public function create(CreateFamilyData $data): Family
    {
        $familyEntity = Family::create($data);
        $eloquentFamily = EloquentFamily::create($familyEntity->toPrimitives());

        if (!empty($data->taxRateIds)) {
            $eloquentFamily->taxRates()->sync($data->taxRateIds);
        }

        return FamilyMapper::toDomain($eloquentFamily->load('taxRates'));
    }

    public function update(int $id, UpdateFamilyData $data): Family
    {
        $eloquentFamily = EloquentFamily::findOrFail($id);
        $familyEntity = FamilyMapper::toDomain($eloquentFamily);
        $updatedEntity = $familyEntity->updateFrom($data);

        $eloquentFamily->update($updatedEntity->toPrimitives());

        if ($data->taxRateIds !== null) {
            $eloquentFamily->taxRates()->sync($data->taxRateIds);
        }

        return FamilyMapper::toDomain($eloquentFamily->load('taxRates'));
    }

    public function delete(int $id): bool
    {
        $eloquentFamily = EloquentFamily::findOrFail($id);
        return $eloquentFamily->delete();
    }


}
