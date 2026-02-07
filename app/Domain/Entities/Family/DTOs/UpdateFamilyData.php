<?php

namespace App\Domain\Entities\Family\DTOs;

class UpdateFamilyData
{
    public function __construct(
        public readonly ?array $taxRateIds,
        public readonly ?string $name,
        public readonly ?float $percentage,
        public readonly ?bool $isActive,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            taxRateIds: $data['tax_rate_ids'] ?? null,
            name: $data['name'] ?? null,
            percentage: $data['percentage'] ?? null,
            isActive: $data['is_active'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'tax_rate_ids' => $this->taxRateIds,
            'name' => $this->name,
            'percentage' => $this->percentage,
            'is_active' => $this->isActive,
        ], fn($value) => !is_null($value));
    }
}
