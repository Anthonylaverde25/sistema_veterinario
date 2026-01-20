<?php

namespace App\Domain\Interfaces\Roles;

use App\Domain\Entities\Roles\Role;
use App\Models\Role as RoleModel;

interface RoleRepositoryInterface
{
    public function index(int $perPage = 15): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    public function show(int $id): ?Role;
    public function findByIdOrFail(int $id): Role;
    public function findByCode(string $code): ?Role;
    public function paginate(int $perPage = 15): array;
    public function save(Role $role): Role;
    public function update(Role $role): Role;
    public function delete(int $id): bool;
    public function toModel(Role $role): RoleModel;
    public function toEntity(RoleModel $model): Role;
}
