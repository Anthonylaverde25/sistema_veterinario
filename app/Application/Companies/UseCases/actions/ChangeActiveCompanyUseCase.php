<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;


final class ChangeActiveCompanyUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $companyId): void
    {
        $this->companyRepositoryAction->changeActiveCompany($companyId);
    }
}