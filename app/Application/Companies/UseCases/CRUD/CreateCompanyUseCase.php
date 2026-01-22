<?php

namespace App\Application\Companies\UseCases\CRUD;

use App\Domain\Entities\Companies\Company;
use App\Domain\Entities\Companies\DTOs\CreateCompanyData;
use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;

class CreateCompanyUseCase
{
    public function __construct(
        private readonly CompanyRepositoryInterface $repository
    ) {
    }

    public function execute(CreateCompanyData $data): Company
    {
        $company = Company::create($data);
        $savedCompany = $this->repository->create($company);

        return $savedCompany;
    }
}
