<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Interfaces\Roles\RoleRepositoryInterface;
use App\Domain\Entities\Roles\Role;
use App\Infrastructure\Persistence\Mappers\Role\RoleMapper;
use App\Models\Role as EloquentRole;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentRoleRepository implements RoleRepositoryInterface
{

    public function index(int $perPage = 15): LengthAwarePaginator
    {
        return EloquentRole::paginate($perPage)
            ->through(fn($r) => Role::fromPrimitives($r));
    }

    public function show(int $id): Role
    {
        $eloquetRole = EloquentRole::findOrFail($id);
        return RoleMapper::toDomain($eloquetRole);

    }


    // public function show(int $id): ?Role
    // {
    //     $model = EloquentRole::find($id);
    //     return $model ? $this->toEntity($model) : null;
    // }

    public function create(Role $role): Role
    {
        $eloquentRole = EloquentRole::create(RoleMapper::toEloquent($role));
        return $this->toEntity($eloquentRole);
    }

    public function update(Role $role): Role
    {

        $eloquentRole = EloquentRole::findOrFail($role->getId());
        $eloquentRole->update(RoleMapper::toEloquent($role));
        return RoleMapper::toDomain($eloquentRole);
    }



    // public function update(Role $role): Role
    // {
    //     if ($role->getId() === null) {
    //         throw new \InvalidArgumentException("Role ID is required for update");
    //     }

    //     $model = EloquentRole::findOrFail($role->getId());
    //     $model->fill($this->roleToArray($role));
    //     $model->save();

    //     return $this->toEntity($model);
    // }





    //antigua funcion de crear

    // public function save(Role $role): Role
    // {
    //     $model = $this->toModel($role);
    //     $model->save();

    //     return $this->toEntity($model);
    // }

    public function findByIdOrFail(int $id): Role
    {
        $model = EloquentRole::findOrFail($id);
        return $this->toEntity($model);
    }

    public function findByCode(string $code): ?Role
    {
        $model = EloquentRole::where('code', $code)->first();
        return $model ? $this->toEntity($model) : null;
    }



    public function paginate(int $perPage = 15): array
    {
        $paginator = EloquentRole::paginate($perPage);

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




    public function delete(int $id): bool
    {
        return EloquentRole::destroy($id) > 0;
    }

    public function toModel(Role $role): EloquentRole
    {
        $attributes = $this->roleToArray($role);

        if ($role->getId()) {
            $model = EloquentRole::find($role->getId());
            $model?->fill($attributes);
            return $model ?? new EloquentRole($attributes);
        }

        return new EloquentRole($attributes);
    }

    public function toEntity(EloquentRole $model): Role
    {
        return Role::fromPrimitives($model);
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
