<?php

declare(strict_types=1);

namespace App\Domain\Entities\Companies;

use App\Models\CompanySetting as EloquentCompanySetting;

final class CompanySettings
{
    private function __construct(
        private readonly int $maxUsers,
        private readonly int $maxStorageMb,
        private readonly string $timezone,
        private readonly int $maxStores = 1,
        private readonly ?int $defaultStoreId = null,
    ) {}

    public static function fromPrimitives(EloquentCompanySetting $setting): self
    {
        return new self(
            maxUsers: $setting->max_users,
            maxStorageMb: $setting->max_storage_mb ?? 1024, // Default fallback
            timezone: $setting->timezone,
            maxStores: (int) ($setting->max_stores ?? 1),
            defaultStoreId: $setting->default_store_id,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'maxUsers' => $this->maxUsers,
            'maxStorageMb' => $this->maxStorageMb,
            'timezone' => $this->timezone,
            'maxStores' => $this->maxStores,
            'defaultStoreId' => $this->defaultStoreId,
        ];
    }

    // Getters
    public function getMaxUsers(): int
    {
        return $this->maxUsers;
    }

    public function getMaxStorageMb(): int
    {
        return $this->maxStorageMb;
    }

    public function getTimezone(): string
    {
        return $this->timezone;
    }

    public function getMaxStores(): int
    {
        return $this->maxStores;
    }

    public function getDefaultStoreId(): ?int
    {
        return $this->defaultStoreId;
    }
}
