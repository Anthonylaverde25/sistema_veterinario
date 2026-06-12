<?php

namespace App\Domain\Entities\JobPosition;

class JobPosition
{
    public function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly int $departmentId,
        private readonly string $name,
        private readonly string $code,
        private readonly ?string $description = null,
        private readonly bool $isActive = true
    ) {}

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getDepartmentId(): int
    {
        return $this->departmentId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->companyId,
            'department_id' => $this->departmentId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}
