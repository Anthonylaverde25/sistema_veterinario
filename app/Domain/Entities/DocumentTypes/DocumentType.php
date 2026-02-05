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
        private readonly string $category,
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
            category: $documentType->category,
            sortOrder: $documentType->sort_order,
            isActive: $documentType->is_active
        );
    }

    public function toPrimitives(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'category' => $this->category,
            'sort_order' => $this->sortOrder,
            'is_active' => $this->isActive,
        ];
    }

    public function toEntity(): EloquentDocumentType
    {
        return EloquentDocumentType::fromPrimitives($this);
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

    public function getCategory(): string
    {
        return $this->category;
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

        if (empty($this->category)) {
            throw new \InvalidArgumentException('Category is required');
        }
    }
}
