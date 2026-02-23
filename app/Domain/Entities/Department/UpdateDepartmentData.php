<?php

namespace App\Domain\Entities\Department;

class UpdateDepartmentData
{
    public function __construct(
        public readonly ?int $companyId = null,
        public readonly ?string $name = null,
        public readonly ?string $code = null,
        public readonly ?string $description = null,
        public readonly ?int $managerId = null,
        public readonly ?int $parentId = null,
        public readonly ?bool $isActive = null,
        public readonly ?array $userIds = null,
    ) {
    }

    public function toArray(): array
    {
        return array_filter([
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'manager_id' => $this->managerId,
            'parent_id' => $this->parentId,
            'is_active' => $this->isActive,
        ], fn($value) => $value !== null);
    }
}
