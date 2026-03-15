<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Department;

use App\Domain\Entities\Department\Department;
use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;
use App\Models\Department as EloquentDepartment;
use Illuminate\Support\Facades\DB;

class EloquentDepartmentRepositoryCrud implements DepartmentRepositoryInterface
{
    private array $relations = ['manager', 'users'];

    public function all(): array
    {
        $models = EloquentDepartment::forActiveCompany()
            ->with($this->relations)
            ->get();

        return $models->map(fn ($model) => DepartmentMapper::toDomain($model))->all();
    }

    public function allWithChildren(): array
    {
        // Load only root departments, but eager load infinite children and their managers
        $models = EloquentDepartment::forActiveCompany()
            ->whereNull('parent_id')
            ->with(['manager', 'children.manager', 'children.children.manager'])
            // In a real infinite tree we would use a recursive query or nested sets, but
            // eager loading a few levels is manageable for standard organizations.
            ->get();

        return $models->map(fn ($model) => DepartmentMapper::toDomain($model))->all();
    }

    public function find(int $id): ?Department
    {
        $model = EloquentDepartment::forActiveCompany()
            ->with(array_merge($this->relations, ['parent', 'children']))
            ->find($id);

        if (! $model) {
            return null;
        }

        return DepartmentMapper::toDomain($model);
    }

    public function create(Department $entity): Department
    {
        return DB::transaction(function () use ($entity) {
            $model = EloquentDepartment::create($entity->toPrimitives());

            if ($entity->getUserIds() !== null) {
                $model->users()->sync($entity->getUserIds());
            }

            return DepartmentMapper::toDomain($model->load($this->relations));
        });
    }

    public function update(Department $entity): Department
    {
        return DB::transaction(function () use ($entity) {
            $model = EloquentDepartment::findOrFail($entity->getId());
            $model->update($entity->toPrimitives());

            if ($entity->getUserIds() !== null) {
                $model->users()->sync($entity->getUserIds());
            }

            return DepartmentMapper::toDomain($model->fresh()->load($this->relations));
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $model = EloquentDepartment::forActiveCompany()->findOrFail($id);

            return $model->delete();
        });
    }
}
