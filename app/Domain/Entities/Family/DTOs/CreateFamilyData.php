<?php

namespace App\Domain\Entities\Family\DTOs;

class CreateFamilyData
{
    public function __construct(
        public readonly int $companyId,
        public readonly array $taxRateIds,
        public readonly string $name,
        public readonly float $percentage,
        public readonly bool $isActive = true,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            taxRateIds: $data['tax_rate_ids'] ?? [],
            name: $data['name'],
            percentage: $data['percentage'],
            isActive: $data['is_active'] ?? true,
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'tax_rate_ids' => $this->taxRateIds,
            'name' => $this->name,
            'percentage' => $this->percentage,
            'is_active' => $this->isActive,
        ];
    }
}
