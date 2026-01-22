<?php

namespace App\Application\Companies\UseCases\CRUD;

use App\Domain\Entities\Companies\Company;
use App\Domain\Entities\Companies\DTOs\UpdateCompanyData;
use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;

class UpdateCompanyUseCase
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateCompanyData $data): Company
    {
        $company = Company::update($id, $data);
        return $this->repository->update($company);
    }
}
