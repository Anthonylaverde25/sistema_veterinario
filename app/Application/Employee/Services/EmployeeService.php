<?php

namespace App\Application\Employee\Services;

use App\Application\Employee\UseCases\CreateEmployeeUseCase;
use App\Application\Employee\UseCases\DeleteEmployeeUseCase;
use App\Application\Employee\UseCases\GetEmployeeByIdUseCase;
use App\Application\Employee\UseCases\GetEmployeesUseCase;
use App\Application\Employee\UseCases\UpdateEmployeeUseCase;
use App\Domain\Entities\Employee\DTOs\CreateEmployeeData;
use App\Domain\Entities\Employee\DTOs\UpdateEmployeeData;
use App\Domain\Entities\Employee\Employee;
use Illuminate\Support\Collection;

class EmployeeService
{
    public function __construct(
        private readonly CreateEmployeeUseCase $createEmployeeUseCase,
        private readonly UpdateEmployeeUseCase $updateEmployeeUseCase,
        private readonly GetEmployeesUseCase $getEmployeesUseCase,
        private readonly GetEmployeeByIdUseCase $getEmployeeByIdUseCase,
        private readonly DeleteEmployeeUseCase $deleteEmployeeUseCase
    ) {}

    public function create(CreateEmployeeData $data): Employee
    {
        return $this->createEmployeeUseCase->execute($data);
    }

    public function update(int $id, UpdateEmployeeData $data): Employee
    {
        return $this->updateEmployeeUseCase->execute($id, $data);
    }

    public function index(?string $search = null): Collection
    {
        return $this->getEmployeesUseCase->execute($search);
    }

    public function show(int $id): ?Employee
    {
        return $this->getEmployeeByIdUseCase->execute($id);
    }

    public function delete(int $id): bool
    {
        return $this->deleteEmployeeUseCase->execute($id);
    }
}
