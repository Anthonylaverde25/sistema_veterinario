<?php

declare(strict_types=1);

namespace App\Domain\Entities\Category;

use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Models\Category as EloquentCategory;

final class Category
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly ?int $parentId,
        private readonly string $name,
        private readonly ?string $description,
        private readonly bool $isActive,
        private readonly ?string $parentName = null,
        private readonly array $children = [],
    ) {
        $this->validate();
    }

    public static function create(CreateCategoryData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            parentId: $data->parentId,
            name: $data->name,
            description: $data->description,
            isActive: $data->isActive,
        );
    }

    public function updateFrom(UpdateCategoryData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            parentId: $data->parentId !== null ? $data->parentId : $this->parentId,
            name: $data->name ?? $this->name,
            description: $data->description !== null ? $data->description : $this->description,
            isActive: $data->isActive ?? $this->isActive,
            parentName: $this->parentName,
            children: $this->children,
        );
    }

    public static function fromPrimitives(EloquentCategory $model): self
    {
        return new self(
            id: $model->id,
            companyId: $model->company_id,
            parentId: $model->parent_id,
            name: $model->name,
            description: $model->description,
            isActive: (bool) $model->is_active,
            parentName: $model->relationLoaded('parent') && $model->parent ? $model->parent->name : null,
            children: $model->relationLoaded('children')
            ? $model->children->map(fn ($child) => self::fromPrimitives($child))->toArray()
            : [],
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->companyId,
            'parent_id' => $this->parentId,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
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

    public function getParentName(): ?string
    {
        return $this->parentName;
    }

    public function getChildren(): array
    {
        return $this->children;
    }

    private function validate(): void
    {
        if (empty($this->name)) {
            throw new \InvalidArgumentException('Name is required');
        }
    }
}
