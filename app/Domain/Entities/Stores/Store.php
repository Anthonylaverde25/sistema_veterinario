<?php

declare(strict_types=1);

namespace App\Domain\Entities\Stores;

use App\Domain\Entities\Stores\DTOs\{CreateStoreData, UpdateStoreData};
use App\Models\Store as EloquentStore;

final class Store
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $name,
        private readonly ?string $code,
        private readonly bool $isActive
    ) {
        $this->validate();
    }

    public static function create(CreateStoreData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            name: $data->name,
            code: $data->code,
            isActive: $data->isActive
        );
    }

    public function updateFrom(UpdateStoreData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            name: $data->name ?? $this->name,
            code: $data->code ?? $this->code,
            isActive: $data->isActive ?? $this->isActive
        );
    }

    public static function fromPrimitives(EloquentStore $store): self
    {
        return new self(
            id: $store->id,
            companyId: $store->company_id,
            name: $store->name,
            code: $store->code,
            isActive: $store->is_active
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'is_active' => $this->isActive,
        ];
    }

    public function toModel(): EloquentStore
    {
        return new EloquentStore($this->toPrimitives());
    }

    // Getters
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

    public function getCode(): ?string
    {
        return $this->code;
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
    }
}
