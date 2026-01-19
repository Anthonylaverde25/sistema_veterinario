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

    public function execute(array $data): Role
    {
        $roleData = new CreateRoleData(
            $data['name'],
            $data['code'],
            $data['description'] ?? '',
            $data['active'] ?? true,
        );

        $role = Role::create($roleData);

        $savedRole = $this->repository->save($role);

        return $savedRole;
    }
}
