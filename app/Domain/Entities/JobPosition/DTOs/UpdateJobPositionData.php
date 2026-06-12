<?php

namespace App\Domain\Entities\JobPosition\DTOs;

class UpdateJobPositionData
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $code = null,
        public readonly ?string $description = null,
        public readonly ?bool $is_active = null
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            code: $data['code'] ?? null,
            description: $data['description'] ?? null,
            is_active: isset($data['is_active']) ? (bool) $data['is_active'] : null
        );
    }
}
