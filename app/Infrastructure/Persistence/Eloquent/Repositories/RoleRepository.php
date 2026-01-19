<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Interfaces\Roles\RoleRepositoryInterface;
use App\Domain\Entities\Roles\Role;
use App\Models\Role as RoleModel;

class RoleRepository implements RoleRepositoryInterface
{
    public function show(int $id): ?Role
    {
        $model = RoleModel::find($id);
        return $model ? $this->toEntity($model) : null;
    }

    public function findByIdOrFail(int $id): Role
    {
        $model = RoleModel::findOrFail($id);
        return $this->toEntity($model);
    }

    public function findByCode(string $code): ?Role
    {
        $model = RoleModel::where('code', $code)->first();
        return $model ? $this->toEntity($model) : null;
    }

    public function index(int $perPage = 15): array
    {
        return RoleModel::paginate($perPage)
            ->map(fn($model) => $this->toEntity($model))
            ->toArray();
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = RoleModel::paginate($perPage);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function save(Role $role): Role
    {
        $model = $this->toModel($role);
        $model->save();

        return $this->toEntity($model);
    }

    public function update(Role $role): Role
    {
        if ($role->getId() === null) {
            throw new \InvalidArgumentException("Role ID is required for update");
        }

        $model = RoleModel::findOrFail($role->getId());
        $model->fill($this->roleToArray($role));
        $model->save();

        return $this->toEntity($model);
    }

    public function delete(int $id): bool
    {
        return RoleModel::destroy($id) > 0;
    }

    public function toModel(Role $role): RoleModel
    {
        $attributes = $this->roleToArray($role);

        if ($role->getId()) {
            $model = RoleModel::find($role->getId());
            $model?->fill($attributes);
            return $model ?? new RoleModel($attributes);
        }

        return new RoleModel($attributes);
    }

    public function toEntity(RoleModel $model): Role
    {
        return Role::fromPrimitives(
            id: $model->id,
            name: $model->name,
            code: $model->code,
            description: $model->description,
            active: (bool) $model->active,
        );
    }

    private function roleToArray(Role $role): array
    {
        return [
            'name' => $role->getName(),
            'code' => $role->getCode(),
            'description' => $role->getDescription(),
            'active' => $role->isActive(),
        ];
    }
}
