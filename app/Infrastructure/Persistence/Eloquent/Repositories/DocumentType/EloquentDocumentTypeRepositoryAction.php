<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\DocumentType;

use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryActionInterface;
use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Infrastructure\Persistence\Mappers\DocumentType\DocumentTypeMapper;
use App\Models\DocumentType as EloquentDocumentType;

class EloquentDocumentTypeRepositoryAction implements DocumentTypeRepositoryActionInterface
{
    public function indexByCategory(string $category): array
    {
        $documentTypes = EloquentDocumentType::where('category', $category)->get();
        return $documentTypes->map(fn(EloquentDocumentType $type) => DocumentTypeMapper::toDomain($type))->toArray();
    }
}