<?php

declare(strict_types=1);

namespace App\Domain\Entities\DocumentTypes;

use App\Models\DocumentType as EloquentDocumentType;

final class DocumentType
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly string $code,
        private readonly ?string $description,
        private readonly string $module,
        private readonly array $settings,
        private readonly int $sortOrder,
        private readonly bool $isActive
    ) {
        $this->validate();
    }

    public static function fromPrimitives(EloquentDocumentType $documentType): self
    {
        return new self(
            id: $documentType->id,
            name: $documentType->name,
            code: $documentType->code,
            description: $documentType->description,
            module: $documentType->module,
            settings: $documentType->settings ?? [],
            sortOrder: (int) $documentType->sort_order,
            isActive: (bool) $documentType->is_active
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'module' => $this->module,
            'settings' => $this->settings,
            'sort_order' => $this->sortOrder,
            'is_active' => $this->isActive,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getModule(): string
    {
        return $this->module;
    }

    public function getSettings(): array
    {
        return $this->settings;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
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

        if (empty($this->code)) {
            throw new \InvalidArgumentException('Code is required');
        }
    }
}
