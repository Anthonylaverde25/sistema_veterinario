<?php

namespace App\Application\Department\UseCases;

use App\Domain\Entities\Department\CreateDepartmentData;
use App\Domain\Entities\Department\Department;
use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;

class CreateDepartmentUseCase
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {
    }

    public function execute(CreateDepartmentData $data): Department
    {
        $department = new Department(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            code: $data->code,
            description: $data->description,
            managerId: $data->managerId,
            parentId: $data->parentId,
            isActive: $data->isActive,
            userIds: $data->userIds
        );

        return $this->departmentRepository->create($department);
    }
}
