<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\JobPosition;

use App\Domain\Entities\JobPosition\JobPosition;
use App\Domain\Interfaces\JobPosition\JobPositionRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\JobPositionMapper;
use App\Models\JobPosition as EloquentJobPosition;
use Illuminate\Support\Collection;

class EloquentJobPositionRepository implements JobPositionRepositoryInterface
{
    public function index(?int $departmentId = null): Collection
    {
        $query = EloquentJobPosition::forActiveCompany();

        if ($departmentId !== null) {
            $query->where('department_id', $departmentId);
        }

        $models = $query->get();

        return $models->map(fn (EloquentJobPosition $model) => JobPositionMapper::toDomain($model));
    }

    public function show(int $id): ?JobPosition
    {
        $model = EloquentJobPosition::forActiveCompany()->find($id);

        if (! $model) {
            return null;
        }

        return JobPositionMapper::toDomain($model);
    }

    public function create(JobPosition $entity): JobPosition
    {
        $model = JobPositionMapper::toEloquent($entity);
        $model->save();

        return JobPositionMapper::toDomain($model);
    }

    public function update(JobPosition $entity): JobPosition
    {
        $model = JobPositionMapper::toEloquent($entity);
        $model->save();

        return JobPositionMapper::toDomain($model);
    }

    public function delete(int $id): bool
    {
        return EloquentJobPosition::forActiveCompany()->where('id', $id)->delete() > 0;
    }
}
