<?php

namespace App\Domain\Entities\FileType;

class FileType
{
    public function __construct(
        private readonly ?int $id = null,
        private readonly int $companyId,
        private readonly string $name,
        private readonly ?string $description = null,
        private readonly bool $isActive = true,
    ) {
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

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->companyId,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }
}
