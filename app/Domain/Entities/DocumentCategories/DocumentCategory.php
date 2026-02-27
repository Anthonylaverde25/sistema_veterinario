<?php

declare(strict_types=1);

namespace App\Domain\Entities\DocumentCategories;

use App\Models\DocumentCategory as EloquentDocumentCategory;

final class DocumentCategory
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $name,
        private readonly string $code,
        private readonly string $module,
        private readonly ?array $settings,
        private readonly bool $isActive
    ) {
    }

    public static function fromPrimitives(EloquentDocumentCategory $model): self
    {
        return new self(
            id: $model->id,
            name: $model->name,
            code: $model->code,
            module: $model->module,
            settings: $model->settings,
            isActive: (bool) $model->is_active
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'module' => $this->module,
            'settings' => $this->settings,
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

    public function getModule(): string
    {
        return $this->module;
    }

    public function getSettings(): ?array
    {
        return $this->settings;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }
}
