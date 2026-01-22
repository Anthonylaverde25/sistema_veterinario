<?php

namespace App\Application\Companies\UseCases\CRUD;

use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;

class DeleteCompanyUseCase
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
