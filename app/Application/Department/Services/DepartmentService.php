<?php

namespace App\Application\Department\Services;

use App\Application\Department\UseCases\CreateDepartmentUseCase;
use App\Application\Department\UseCases\DeleteDepartmentUseCase;
use App\Application\Department\UseCases\IndexDepartmentsUseCase;
use App\Application\Department\UseCases\ShowDepartmentUseCase;
use App\Application\Department\UseCases\UpdateDepartmentUseCase;
use App\Domain\Entities\Department\CreateDepartmentData;
use App\Domain\Entities\Department\UpdateDepartmentData;
use App\Domain\Entities\Department\Department;

class DepartmentService
{
    public function __construct(
        private readonly CreateDepartmentUseCase $createDepartmentUseCase,
        private readonly UpdateDepartmentUseCase $updateDepartmentUseCase,
        private readonly IndexDepartmentsUseCase $indexDepartmentsUseCase,
        private readonly ShowDepartmentUseCase $showDepartmentUseCase,
        private readonly DeleteDepartmentUseCase $deleteDepartmentUseCase
    ) {
    }

    public function create(CreateDepartmentData $data): Department
    {
        return $this->createDepartmentUseCase->execute($data);
    }

    public function update(int $id, UpdateDepartmentData $data): Department
    {
        return $this->updateDepartmentUseCase->execute($id, $data);
    }

    /**
     * @return Department[]
     */
    public function index(): array
    {
        return $this->indexDepartmentsUseCase->execute();
    }

    public function show(int $id): ?Department
    {
        return $this->showDepartmentUseCase->execute($id);
    }

    public function destroy(int $id): bool
    {
        return $this->deleteDepartmentUseCase->execute($id);
    }
}
