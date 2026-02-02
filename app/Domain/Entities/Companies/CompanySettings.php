<?php
declare(strict_types=1);

namespace App\Domain\Entities\Companies;

use App\Models\CompanySetting as EloquentCompanySetting;

final class CompanySettings
{
    private function __construct(
        private readonly int $maxUsers,
        private readonly int $maxStorageMb,
        private readonly string $currency,
        private readonly string $timezone,
    ) {
    }

    public static function fromPrimitives(EloquentCompanySetting $setting): self
    {
        return new self(
            maxUsers: $setting->max_users,
            maxStorageMb: $setting->max_storage_mb ?? 1024, // Default fallback
            currency: $setting->currency,
            timezone: $setting->timezone,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'maxUsers' => $this->maxUsers,
            'maxStorageMb' => $this->maxStorageMb,
            'currency' => $this->currency,
            'timezone' => $this->timezone,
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

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getTimezone(): string
    {
        return $this->timezone;
    }
}
