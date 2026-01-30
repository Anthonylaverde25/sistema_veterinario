<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Entities\Contacts\Contact;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class AddCompanyContactUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $companyId, Contact $data): Contact
    {
        return $this->companyRepositoryAction->addCompanyContact($companyId, $data);
    }
}
