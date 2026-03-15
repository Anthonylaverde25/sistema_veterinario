<?php

declare(strict_types=1);

namespace App\Domain\Entities\Contacts;

use App\Domain\Entities\Contacts\DTOs\CreateContactData;
use App\Domain\Entities\Contacts\DTOs\UpdateContactData;
use App\Models\Contact as EloquentContact;

final class Contact
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $email,
        private readonly ?string $phone,
        private readonly ?int $contactableId,
        private readonly ?string $contactableType,
        private readonly bool $default,
    ) {}

    /**
     * Create a new Contact entity
     */
    public static function create(CreateContactData $data): self
    {
        return new self(
            id: null,
            email: $data->email,
            phone: $data->phone,
            contactableId: null,
            contactableType: null,
            default: $data->isDefault,
        );
    }

    /**
     * Update an existing Contact entity
     */
    public function updateFrom(UpdateContactData $data): self
    {
        return new self(
            id: $this->id,
            email: $data->email,
            phone: $data->phone,
            contactableId: $this->contactableId,
            contactableType: $this->contactableType,
            default: $data->isDefault,
        );
    }

    /**
     * Update an existing Contact entity
     */
    public static function update(int $id, UpdateContactData $data): self
    {
        return new self(
            id: $id,
            email: $data->email,
            phone: $data->phone,
            contactableId: null,
            contactableType: null,
            default: $data->isDefault,
        );
    }

    /**
     * Convert Eloquent model to domain entity
     */
    public static function fromPrimitives(EloquentContact $contact): self
    {
        return new self(
            id: $contact->id,
            email: $contact->email,
            phone: $contact->phone,
            contactableId: $contact->contactable_id,
            contactableType: $contact->contactable_type,
            default: $contact->default ?? false,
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

    public function getDefault(): bool
    {
        return $this->default;
    }
}
