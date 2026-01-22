<?php
declare(strict_types=1);
namespace App\Domain\Entities\Contacts;

use App\Domain\Entities\Contacts\DTOs\{CreateContactData, UpdateContactData};
use App\Models\Contact as EloquentContact;

final class Contact
{
    private function __construct(
        private readonly int|null $id,
        private readonly string $email,
        private readonly string|null $phone,
        private readonly int|null $contactableId,
        private readonly string|null $contactableType,
    ) {
    }

    /**
     * Create a new Contact entity
     * @param CreateContactData $data
     * @return Contact
     */
    public static function create(CreateContactData $data): self
    {
        return new self(
            id: null,
            email: $data->email,
            phone: $data->phone,
            contactableId: null,
            contactableType: null,
        );
    }

    /**
     * Update an existing Contact entity
     * @param int $id
     * @param UpdateContactData $data
     * @return Contact
     */
    public static function update(int $id, UpdateContactData $data): self
    {
        return new self(
            id: $id,
            email: $data->email,
            phone: $data->phone,
            contactableId: null,
            contactableType: null,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     * @param EloquentContact $contact
     * @return Contact
     */
    public static function fromPrimitives(EloquentContact $contact): self
    {
        return new self(
            id: $contact->id,
            email: $contact->email,
            phone: $contact->phone,
            contactableId: $contact->contactable_id,
            contactableType: $contact->contactable_type,
        );
    }

    // Getters
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getContactableId(): ?int
    {
        return $this->contactableId;
    }

    public function getContactableType(): ?string
    {
        return $this->contactableType;
    }
}
