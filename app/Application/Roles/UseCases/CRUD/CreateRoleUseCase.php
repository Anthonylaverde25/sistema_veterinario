<?php

namespace App\Application\Roles\UseCases\CRUD;

use App\Domain\Entities\Roles\Role;
use App\Domain\Entities\Roles\DTOs\CreateRoleData;
use App\Domain\Interfaces\Roles\RoleRepositoryInterface;

class CreateRoleUseCase
{
    public function __construct(
        private readonly RoleRepositoryInterface $repository
    ) {
    }

    public function execute(CreateRoleData $data): Role
    {
        $role = Role::create($data);
        $savedRole = $this->repository->create($role);

        return $savedRole;
    }
}
