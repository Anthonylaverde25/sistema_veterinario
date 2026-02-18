<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Unit;

use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Domain\Entities\Unit\Unit;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\UnitMapper;
use App\Models\Unit as EloquentUnit;

class EloquentUnitRepositoryCrud implements UnitRepositoryInterface
{
    public function index(): array
    {
        $units = EloquentUnit::forActiveCompany()->with('type')->get();
        return $units->map(fn(EloquentUnit $model) => UnitMapper::toDomain($model))->toArray();
    }

    public function show(int $id): ?Unit
    {
        $model = EloquentUnit::with('type')->find($id);
        return $model ? UnitMapper::toDomain($model) : null;
    }

    public function create(CreateUnitData $data): Unit
    {
        $entity = Unit::create($data);
        $model = EloquentUnit::create($entity->toPrimitives());
        return UnitMapper::toDomain($model->load('type'));
    }

    public function update(int $id, UpdateUnitData $data): Unit
    {
        $model = EloquentUnit::findOrFail($id);
        $entity = UnitMapper::toDomain($model);
        $updated = $entity->updateFrom($data);
        $model->update($updated->toPrimitives());
        return UnitMapper::toDomain($model->fresh()->load('type'));
    }

    public function delete(int $id): bool
    {
        $model = EloquentUnit::findOrFail($id);
        return $model->delete();
    }
}
