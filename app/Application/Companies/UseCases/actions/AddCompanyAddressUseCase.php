<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class AddCompanyAddressUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $companyId, CreateAddressData $data): Address
    {
        $address = Address::create($data);
        return $this->companyRepositoryAction->addCompanyAddress($companyId, $address);
    }
}
