<?php
declare(strict_types=1);
namespace App\Domain\Entities\Contacts\DTOs;

final readonly class UpdateContactData
{
    public function __construct(
        public string $email,
        public ?string $phone,
        public bool $isDefault = false,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'],
            phone: $data['phone'] ?? null,
            isDefault: $data['default'] ?? false,
        );
    }

    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'phone' => $this->phone,
            'default' => $this->isDefault,
        ];
    }
}
