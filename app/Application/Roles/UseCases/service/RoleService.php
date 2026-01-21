<?php
declare(strict_types=1);
namespace App\Application\Roles\UseCases\service;

use App\Application\Roles\UseCases\CRUD\CreateRoleUseCase;
use App\Application\Roles\UseCases\CRUD\DeleteRoleUseCase;
use App\Application\Roles\UseCases\CRUD\GetRoleUseCase;
use App\Application\Roles\UseCases\CRUD\ListRolesUseCase;
use App\Application\Roles\UseCases\CRUD\UpdateRoleUseCase;
use App\Domain\Entities\Roles\DTOs\CreateRoleData;
use App\Domain\Entities\Roles\DTOs\UpdateRoleData;

final class RoleService
{
    public function __construct(
        private readonly CreateRoleUseCase $createRoleUseCase,
        private readonly GetRoleUseCase $getRoleUseCase,
        private readonly UpdateRoleUseCase $updateRoleUseCase,
        private readonly DeleteRoleUseCase $deleteRoleUseCase,
        private readonly ListRolesUseCase $listRolesUseCase,

    ) {
    }


    public function index(int $perPage = 15)
    {
        return $this->listRolesUseCase->execute($perPage);
    }

    public function create(CreateRoleData $data)
    {
        return $this->createRoleUseCase->execute($data);
    }

    public function show(int $id)
    {
        return $this->getRoleUseCase->execute($id);
    }

    public function update(int $id, UpdateRoleData $data)
    {
        return $this->updateRoleUseCase->execute($id, $data);
    }

    public function delete(int $id)
    {
        return $this->deleteRoleUseCase->execute($id);
    }
}
