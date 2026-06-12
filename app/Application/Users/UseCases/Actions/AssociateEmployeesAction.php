<?php

namespace App\Application\Users\UseCases\Actions;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;

class AssociateEmployeesAction
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(int $userId, array $employeeIds): User
    {
        return $this->repository->associateEmployees($userId, $employeeIds);
    }
}
