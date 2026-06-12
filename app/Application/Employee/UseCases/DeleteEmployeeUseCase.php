<?php

namespace App\Application\Employee\UseCases;

use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;

class DeleteEmployeeUseCase
{
    public function __construct(
        private readonly EmployeeRepositoryInterface $repository
    ) {}

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
