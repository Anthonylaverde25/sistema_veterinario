<?php

namespace App\Application\Department\UseCases;

use App\Domain\Entities\Department\UpdateDepartmentData;
use App\Domain\Entities\Department\Department;
use App\Domain\Interfaces\Department\DepartmentRepositoryInterface;
use Illuminate\Validation\ValidationException;

class UpdateDepartmentUseCase
{
    public function __construct(
        private readonly DepartmentRepositoryInterface $departmentRepository
    ) {
    }

    public function execute(int $id, UpdateDepartmentData $data): Department
    {
        $existingDepartment = $this->departmentRepository->find($id);

        if (!$existingDepartment) {
            throw ValidationException::withMessages([
                'department_id' => ['Department not found.'],
            ]);
        }

        // Prevent self-parenting
        if ($data->parentId !== null && $data->parentId === $id) {
            throw ValidationException::withMessages([
                'parent_id' => ['A department cannot be its own parent.'],
            ]);
        }

        $department = new Department(
            id: $existingDepartment->getId(),
            companyId: $data->companyId ?? $existingDepartment->getCompanyId(),
            name: $data->name ?? $existingDepartment->getName(),
            code: $data->code !== null ? $data->code : $existingDepartment->getCode(),
            description: $data->description !== null ? $data->description : $existingDepartment->getDescription(),
            managerId: $data->managerId !== null ? $data->managerId : $existingDepartment->getManagerId(),
            parentId: $data->parentId !== null ? $data->parentId : $existingDepartment->getParentId(),
            isActive: $data->isActive ?? $existingDepartment->isActive(),
            userIds: $data->userIds !== null ? $data->userIds : $existingDepartment->getUserIds()
        );

        return $this->departmentRepository->update($department);
    }
}
