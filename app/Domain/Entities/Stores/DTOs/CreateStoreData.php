<?php

declare(strict_types=1);

namespace App\Domain\Entities\Stores\DTOs;

final readonly class CreateStoreData
{
    public function __construct(
        public int $companyId,
        public string $name,
        public ?string $code,
        public bool $isActive,
        public array $address = []
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            name: $data['name'],
            code: $data['code'] ?? null,
            isActive: $data['is_active'] ?? true,
            address: $data['address'] ?? [],
        );
    }
}
