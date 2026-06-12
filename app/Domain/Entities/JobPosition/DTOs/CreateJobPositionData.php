<?php

namespace App\Domain\Entities\JobPosition\DTOs;

class CreateJobPositionData
{
    public function __construct(
        public readonly int $company_id,
        public readonly int $department_id,
        public readonly string $name,
        public readonly string $code,
        public readonly ?string $description = null,
        public readonly bool $is_active = true
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            company_id: $data['company_id'],
            department_id: $data['department_id'],
            name: $data['name'],
            code: $data['code'],
            description: $data['description'] ?? null,
            is_active: $data['is_active'] ?? true
        );
    }
}
