<?php

namespace App\Application\Roles\UseCases\CRUD;

use App\Domain\Entities\Roles\DTOs\UpdateRoleData;
use App\Domain\Entities\Roles\Role;
use App\Domain\Interfaces\Roles\RoleRepositoryInterface;

class UpdateRoleUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateRoleData $data): Role
    {
        $updatedRole = Role::update($id, $data);
        return $this->repository->update($updatedRole);
    }
}
