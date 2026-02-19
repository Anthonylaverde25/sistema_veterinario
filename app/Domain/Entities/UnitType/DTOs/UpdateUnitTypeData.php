<?php

namespace App\Domain\Entities\UnitType\DTOs;

class UpdateUnitTypeData
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $applicability = null,
        public readonly ?string $description = null,
        public readonly ?bool $isActive = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            applicability: $data['applicability'] ?? null,
            description: $data['description'] ?? null,
            isActive: isset($data['is_active']) ? (bool) $data['is_active'] : null,
        );
    }
}
