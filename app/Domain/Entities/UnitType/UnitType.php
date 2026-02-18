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
        private readonly ?string $description,
        private readonly bool $isActive,
    ) {
    }

    public static function create(CreateUnitTypeData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            description: $data->description,
            isActive: $data->isActive,
        );
    }

    public function updateFrom(UpdateUnitTypeData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            description: $data->description ?? $this->description,
            isActive: $data->isActive ?? $this->isActive,
        );
    }

    public static function fromPrimitives(EloquentUnitType $model): self
    {
        return new self(
            id: $model->id,
            companyId: $model->company_id,
            name: $model->name,
            description: $model->description,
            isActive: (bool) $model->is_active,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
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
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function isActive(): bool
    {
        return $this->isActive;
    }
}
