<?php

declare(strict_types=1);

namespace App\Domain\Entities\UnitType;

use App\Domain\Entities\UnitType\DTOs\CreateUnitTypeData;
use App\Domain\Entities\UnitType\DTOs\UpdateUnitTypeData;
use App\Models\UnitType as EloquentUnitType;

final class UnitType
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $name,
        private readonly string $applicability,
        private readonly ?string $description,
        private readonly bool $isActive,
        private readonly ?array $units = null,
    ) {}

    public static function create(CreateUnitTypeData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            applicability: $data->applicability,
            description: $data->description,
            isActive: $data->isActive,
            units: null,
        );
    }

    public function updateFrom(UpdateUnitTypeData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            applicability: $data->applicability ?? $this->applicability,
            description: $data->description ?? $this->description,
            isActive: $data->isActive ?? $this->isActive,
            units: $this->units,
        );
    }

    public static function fromPrimitives(EloquentUnitType $model, ?array $units = null): self
    {
        return new self(
            id: $model->id,
            companyId: $model->company_id,
            name: $model->name,
            applicability: $model->applicability,
            description: $model->description,
            isActive: (bool) $model->is_active,
            units: $units,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'applicability' => $this->applicability,
            'description' => $this->description,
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

    public function getApplicability(): string
    {
        return $this->applicability;
    }

    public function getUnits(): ?array
    {
        return $this->units;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }
}
