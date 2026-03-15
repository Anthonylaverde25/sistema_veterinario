<?php

declare(strict_types=1);

namespace App\Domain\Entities\TaxRate;

use App\Domain\Entities\TaxRate\DTOs\CreateTaxRateData;
use App\Domain\Entities\TaxRate\DTOs\UpdateTaxRateData;
use App\Domain\Entities\TaxType\TaxType;
use App\Models\TaxRate as EloquentTaxRate;

final class TaxRate
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly int $taxTypeId,
        private readonly string $name,
        private readonly float $percentage,
        private readonly ?TaxType $taxType = null
    ) {
        $this->validate();
    }

    public static function create(CreateTaxRateData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            taxTypeId: $data->taxTypeId,
            name: $data->name,
            percentage: $data->percentage
        );
    }

    public function updateFrom(UpdateTaxRateData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            taxTypeId: $data->taxTypeId ?? $this->taxTypeId,
            name: $data->name ?? $this->name,
            percentage: $data->percentage ?? $this->percentage,
            taxType: $this->taxType
        );
    }

    public static function fromPrimitives(EloquentTaxRate $taxRate): self
    {
        return new self(
            id: $taxRate->id,
            companyId: $taxRate->company_id,
            taxTypeId: $taxRate->tax_type_id,
            name: $taxRate->name,
            percentage: (float) $taxRate->percentage,
            taxType: $taxRate->relationLoaded('taxType') ? TaxType::fromPrimitives($taxRate->taxType) : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'tax_type_id' => $this->taxTypeId,
            'name' => $this->name,
            'percentage' => $this->percentage,
        ];
    }

    public function toEntity(): EloquentTaxRate
    {
        return EloquentTaxRate::fromPrimitives($this);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getTaxTypeId(): int
    {
        return $this->taxTypeId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPercentage(): float
    {
        return $this->percentage;
    }

    public function getTaxType(): ?TaxType
    {
        return $this->taxType;
    }

    public function getTaxTypeCode(): ?string
    {
        return $this->taxType?->getCode();
    }

    private function validate()
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }

        if ($this->percentage < 0 || $this->percentage > 100) {
            throw new \InvalidArgumentException('Percentage must be between 0 and 100');
        }
    }
}
