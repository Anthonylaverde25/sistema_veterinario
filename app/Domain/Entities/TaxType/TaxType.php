<?php
declare(strict_types=1);
namespace App\Domain\Entities\TaxType;

use App\Domain\Entities\TaxType\DTOs\{CreateTaxTypeData, UpdateTaxTypeData};
use App\Models\TaxType as EloquentTaxType;

final class TaxType
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $name,
        private readonly string $code,
        private readonly string $description,
        private readonly bool $isActive
    ) {
        $this->validate();
    }

    public static function create(CreateTaxTypeData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            code: $data->code,
            description: $data->description,
            isActive: $data->isActive
        );
    }

    public function updateFrom(UpdateTaxTypeData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            code: $data->code ?? $this->code,
            description: $data->description ?? $this->description,
            isActive: $data->isActive ?? $this->isActive
        );
    }

    public static function fromPrimitives(EloquentTaxType $taxType): self
    {
        return new self(
            id: $taxType->id,
            companyId: $taxType->company_id,
            name: $taxType->name,
            code: $taxType->code,
            description: $taxType->description,
            isActive: $taxType->is_active
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }

    public function toEntity(): EloquentTaxType
    {
        return EloquentTaxType::fromPrimitives($this);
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

    public function getCode(): string
    {
        return $this->code;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getIsActive(): bool
    {
        return $this->isActive;
    }

    private function validate()
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }

        if (empty($this->code)) {
            throw new \InvalidArgumentException('Code is required');
        }

        if (strlen($this->code) > 50) {
            throw new \InvalidArgumentException('Code cannot exceed 50 characters');
        }
    }
}
