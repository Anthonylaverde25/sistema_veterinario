<?php
namespace App\Domain\Entities\Category\DTOs;
class UpdateCategoryData
{
    public function __construct(
        public readonly ?int $parentId = null,
        public readonly ?string $name = null,
        public readonly ?string $description = null,
        public readonly ?bool $isActive = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            parentId: $data['parent_id'] ?? null,
            name: $data['name'] ?? null,
            description: $data['description'] ?? null,
            isActive: $data['is_active'] ?? null,
        );
    }

    public function toArray(): array
    {
        return array_filter([
            'parent_id' => $this->parentId,
            'name' => $this->name,
            'description' => $this->description,
            'is_active' => $this->isActive,
        ], fn($v) => !is_null($v));
    }
}
