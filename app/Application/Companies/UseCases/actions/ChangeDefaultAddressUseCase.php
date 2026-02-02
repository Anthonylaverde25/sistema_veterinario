<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class ChangeDefaultAddressUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $addressId): void
    {
        $this->companyRepositoryAction->changeDefaultAddress($addressId);
    }
}
