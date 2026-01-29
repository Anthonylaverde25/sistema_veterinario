<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class AddCompanyAddressUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $companyId, Address $data): Address
    {
        return $this->companyRepositoryAction->addCompanyAddress($companyId, $data);
    }
}
