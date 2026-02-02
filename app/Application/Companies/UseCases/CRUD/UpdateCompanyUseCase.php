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
        $currentCompany = $this->repository->findByIdOrFail($id);

        $mergedData = new UpdateCompanyData(
            name: $data->name ?? $currentCompany->getName(),
            cif: $data->cif ?? $currentCompany->getCif(),
            website: $data->website ?? $currentCompany->getWebsite(),
            brand_color: $data->brand_color ?? $currentCompany->getBrandColor(),
            logo: $data->logo,
            favicon: $data->favicon
        );

        $company = Company::update($id, $mergedData);
        return $this->repository->update($company);
    }
}
