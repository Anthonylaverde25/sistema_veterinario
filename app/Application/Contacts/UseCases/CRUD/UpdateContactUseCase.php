<?php
declare(strict_types=1);

namespace App\Application\Contacts\UseCases\CRUD;

use App\Domain\Interfaces\Contacts\ContactRepositoryInterface;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Contacts\DTOs\UpdateContactData;

class UpdateContactUseCase
{
    public function __construct(private readonly ContactRepositoryInterface $contactRepository)
    {
    }

    public function execute(int $id, UpdateContactData $data): Contact
    {
        $contact = $this->contactRepository->findByIdOrFail($id);
        $updatedContact = $contact->updateFrom($data);
        return $this->contactRepository->update($updatedContact);
    }
}
