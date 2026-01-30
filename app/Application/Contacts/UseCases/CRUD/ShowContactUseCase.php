<?php
namespace App\Application\Contacts\UseCases\CRUD;

use App\Domain\Interfaces\Contacts\ContactRepositoryInterface;
use App\Domain\Entities\Contacts\Contact;

class ShowContactUseCase
{
    public function __construct(private ContactRepositoryInterface $contactRepository)
    {
    }

    public function execute(int $id): Contact
    {
        return $this->contactRepository->show($id);
    }
}
