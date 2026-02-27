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
        private readonly ?int $documentCategoryId,
        private readonly int $sortOrder,
        private readonly bool $isActive,
        private readonly ?\App\Domain\Entities\DocumentCategories\DocumentCategory $category = null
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
            documentCategoryId: $documentType->document_category_id,
            sortOrder: $documentType->sort_order,
            isActive: $documentType->is_active,
            category: $documentType->relationLoaded('category') && $documentType->category
            ? \App\Domain\Entities\DocumentCategories\DocumentCategory::fromPrimitives($documentType->category)
            : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'document_category_id' => $this->documentCategoryId,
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

    public function getDocumentCategoryId(): ?int
    {
        return $this->documentCategoryId;
    }

    public function getCategory(): ?\App\Domain\Entities\DocumentCategories\DocumentCategory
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
    }
}
