<?php

namespace App\Domain\Entities\Department;

class CreateDepartmentData
{
    public function __construct(
        public readonly int $companyId,
        public readonly string $name,
        public readonly ?string $code = null,
        public readonly ?string $description = null,
        public readonly ?int $managerId = null,
        public readonly ?int $parentId = null,
        public readonly bool $isActive = true,
        public readonly ?array $userIds = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'manager_id' => $this->managerId,
            'parent_id' => $this->parentId,
            'is_active' => $this->isActive,
        ];
    }
}
