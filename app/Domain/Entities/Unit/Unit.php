<?php

declare(strict_types=1);

namespace App\Domain\Entities\Unit;

use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Models\Unit as EloquentUnit;

final class Unit
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly int $unitTypeId,
        private readonly string $code,
        private readonly string $name,
        private readonly ?string $unitTypeName = null,
    ) {
        $this->validate();
    }

    public static function create(CreateUnitData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            unitTypeId: $data->unitTypeId,
            code: $data->code,
            name: $data->name,
        );
    }

    public function updateFrom(UpdateUnitData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            unitTypeId: $data->unitTypeId ?? $this->unitTypeId,
            code: $data->code ?? $this->code,
            name: $data->name ?? $this->name,
            unitTypeName: $this->unitTypeName,
        );
    }

    public static function fromPrimitives(EloquentUnit $model): self
    {
        return new self(
            id: $model->id,
            companyId: $model->company_id,
            unitTypeId: $model->unit_type_id,
            code: $model->code,
            name: $model->name,
            unitTypeName: $model->relationLoaded('type') ? $model->type->name : null,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'unit_type_id' => $this->unitTypeId,
            'code' => $this->code,
            'name' => $this->name,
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

    public function getUnitTypeId(): int
    {
        return $this->unitTypeId;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getUnitTypeName(): ?string
    {
        return $this->unitTypeName;
    }

    private function validate(): void
    {
        if (empty($this->code)) {
            throw new \InvalidArgumentException('Code is required');
        }
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }
    }
}
