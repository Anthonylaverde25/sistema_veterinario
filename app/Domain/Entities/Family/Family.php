<?php

declare(strict_types=1);

namespace App\Domain\Entities\Family;

use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Domain\Entities\TaxRate\TaxRate;
use App\Models\Family as EloquentFamily;

final class Family
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly int $taxRateId,
        private readonly string $name,
        private readonly float $percentage,
        private readonly bool $isActive,
        private readonly ?TaxRate $taxRate = null
    ) {
        $this->validate();
    }

    public static function create(CreateFamilyData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            taxRateId: $data->taxRateId,
            name: $data->name,
            percentage: $data->percentage,
            isActive: $data->isActive
        );
    }

    public function updateFrom(UpdateFamilyData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            taxRateId: $data->taxRateId ?? $this->taxRateId,
            name: $data->name ?? $this->name,
            percentage: $data->percentage ?? $this->percentage,
            isActive: $data->isActive ?? $this->isActive,
            taxRate: $this->taxRate
        );
    }

    public static function fromPrimitives(EloquentFamily $family): self
    {
        return new self(
            id: $family->id,
            companyId: $family->company_id,
            taxRateId: $family->tax_rate_id,
            name: $family->name,
            percentage: (float) $family->percentage,
            isActive: (bool) $family->is_active,
            taxRate: $family->relationLoaded('taxRate') ? TaxRate::fromPrimitives($family->taxRate) : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'tax_rate_id' => $this->taxRateId,
            'name' => $this->name,
            'percentage' => $this->percentage,
            'is_active' => $this->isActive,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getTaxRateId(): int
    {
        return $this->taxRateId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPercentage(): float
    {
        return $this->percentage;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getTaxRate(): ?TaxRate
    {
        return $this->taxRate;
    }

    private function validate(): void
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }

        if ($this->percentage < 0) {
            throw new \InvalidArgumentException('Percentage must be non-negative');
        }
    }
}
