<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Contacts\DTOs\CreateContactData;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class AddCompanyContactUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(int $companyId, CreateContactData $data): Contact
    {
        $contact = Contact::create($data);
        return $this->companyRepositoryAction->addCompanyContact($companyId, $contact);
    }
}
