<?php

namespace App\Domain\Entities\Family\DTOs;

class CreateFamilyData
{
    public function __construct(
        public readonly int $companyId,
        public readonly int $taxRateId,
        public readonly string $name,
        public readonly float $percentage,
        public readonly bool $isActive = true,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            companyId: $data['company_id'],
            taxRateId: $data['tax_rate_id'],
            name: $data['name'],
            percentage: $data['percentage'],
            isActive: $data['is_active'] ?? true,
        );
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'tax_rate_id' => $this->taxRateId,
            'name' => $this->name,
            'percentage' => $this->percentage,
            'is_active' => $this->isActive,
        ];
    }
}
