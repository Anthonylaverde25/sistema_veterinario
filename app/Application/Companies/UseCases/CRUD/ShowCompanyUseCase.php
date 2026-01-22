<?php

namespace App\Application\Companies\UseCases\CRUD;

use App\Domain\Entities\Companies\Company;
use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;

class ShowCompanyUseCase
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): Company
    {
        return $this->repository->show($id);
    }
}
