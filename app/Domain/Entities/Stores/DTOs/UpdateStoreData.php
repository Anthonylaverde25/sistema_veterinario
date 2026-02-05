<?php

declare(strict_types=1);

namespace App\Domain\Entities\Stores\DTOs;

final readonly class UpdateStoreData
{
    public function __construct(
        public ?string $name = null,
        public ?string $code = null,
        public ?bool $isActive = null,
        public ?array $address = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            code: $data['code'] ?? null,
            isActive: $data['is_active'] ?? null,
            address: $data['address'] ?? null
        );
    }
}
