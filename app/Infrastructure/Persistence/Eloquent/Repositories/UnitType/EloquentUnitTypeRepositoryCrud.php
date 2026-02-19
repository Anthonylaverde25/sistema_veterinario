<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\UnitType;

use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Domain\Entities\UnitType\UnitType;
use App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\UnitTypeMapper;
use App\Models\UnitType as EloquentUnitType;

class EloquentUnitTypeRepositoryCrud implements UnitTypeRepositoryInterface
{
    public function index(): array
    {
        $unitTypes = EloquentUnitType::forActiveCompany()->with('units')->get();
        return $unitTypes->map(fn(EloquentUnitType $model) => UnitTypeMapper::toDomain($model))->toArray();
    }

    public function show(int $id): ?UnitType
    {
        $model = EloquentUnitType::find($id);
        return $model ? UnitTypeMapper::toDomain($model) : null;
    }

    public function create(CreateUnitTypeData $data): UnitType
    {
        $entity = UnitType::create($data);
        $model = EloquentUnitType::create($entity->toPrimitives());
        return UnitTypeMapper::toDomain($model);
    }

    public function update(int $id, UpdateUnitTypeData $data): UnitType
    {
        $model = EloquentUnitType::findOrFail($id);
        $entity = UnitTypeMapper::toDomain($model);
        $updated = $entity->updateFrom($data);
        $model->update($updated->toPrimitives());
        return UnitTypeMapper::toDomain($model->fresh());
    }

    public function delete(int $id): bool
    {
        $model = EloquentUnitType::findOrFail($id);
        return $model->delete();
    }
}
