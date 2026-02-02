<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class ChangeDefaultContactUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $contactId): void
    {
        $this->companyRepositoryAction->changeDefaultContact($contactId);
    }
}
