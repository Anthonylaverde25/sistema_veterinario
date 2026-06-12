<?php

namespace App\Application\Employee\UseCases;

use App\Domain\Entities\Employee\Employee;
use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;

class GetEmployeeByIdUseCase
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository
    ) {}

    public function execute(int $id): ?Employee
    {
        return $this->repository->show($id);
    }
}
