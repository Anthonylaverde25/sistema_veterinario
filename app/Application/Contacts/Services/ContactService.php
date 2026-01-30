<?php
declare(strict_types=1);

namespace App\Application\Contacts\Services;

use App\Application\Contacts\UseCases\CRUD\ShowContactUseCase;
use App\Application\Contacts\UseCases\CRUD\UpdateContactUseCase;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Contacts\DTOs\UpdateContactData;

final class ContactService
{
    public function __construct(
        private readonly ShowContactUseCase $showContactUseCase,
        private readonly UpdateContactUseCase $updateContactUseCase
    ) {
    }

    public function show(int $id): Contact
    {
        return $this->showContactUseCase->execute($id);
    }

    public function update(int $id, UpdateContactData $data): Contact
    {
        return $this->updateContactUseCase->execute($id, $data);
    }
}
