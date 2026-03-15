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
        private readonly string $name,
        private readonly float $percentage,
        private readonly bool $isActive,
        private readonly array $taxRates = [],
        private ?array $taxRateIds = null
    ) {
        $this->validate();
    }

    public static function create(CreateFamilyData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            percentage: $data->percentage,
            isActive: $data->isActive,
            taxRates: [], // Initial empty, will be loaded after save
            taxRateIds: $data->taxRateIds
        );
    }

    public function updateFrom(UpdateFamilyData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            percentage: $data->percentage ?? $this->percentage,
            isActive: $data->isActive ?? $this->isActive,
            taxRates: $this->taxRates, // Preserve existing, repo will update real relations
            taxRateIds: $data->taxRateIds
        );
    }

    public static function fromPrimitives(EloquentFamily $family): self
    {
        return new self(
            id: $family->id,
            companyId: $family->company_id,
            name: $family->name,
            percentage: (float) $family->percentage,
            isActive: (bool) $family->is_active,
            taxRates: $family->relationLoaded('taxRates')
            ? $family->taxRates->map(fn ($taxRate) => TaxRate::fromPrimitives($taxRate))->toArray()
            : []
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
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

    public function getTaxRates(): array
    {
        return $this->taxRates;
    }

    public function getTaxRateIds(): ?array
    {
        return $this->taxRateIds;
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
