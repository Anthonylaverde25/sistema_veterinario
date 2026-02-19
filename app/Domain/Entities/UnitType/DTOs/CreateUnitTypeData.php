<?php

namespace App\Domain\Entities\UnitType\DTOs;

class CreateUnitTypeData
{
    public function __construct(
        public readonly int $companyId,
        public readonly string $name,
        public readonly string $applicability,
        public readonly ?string $description = null,
        public readonly bool $isActive = true,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            name: $data['name'],
            applicability: $data['applicability'] ?? 'both',
            description: $data['description'] ?? null,
            isActive: $data['is_active'] ?? true,
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'applicability' => $this->applicability,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}
