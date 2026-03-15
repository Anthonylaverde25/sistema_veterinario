<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\DocumentType;

use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\DocumentType\DocumentTypeMapper;
use App\Models\DocumentType as EloquentDocumentType;

class EloquentDocumentTypeRepositoryCrud implements DocumentTypeRepositoryInterface
{
    public function index(): array
    {
        $documentTypes = EloquentDocumentType::with('statuses')->orderBy('sort_order')->paginate(15);

        return $documentTypes->map(fn (EloquentDocumentType $type) => DocumentTypeMapper::toDomain($type))->toArray();
    }

    public function show(int $id): DocumentType
    {
        $documentType = EloquentDocumentType::with('statuses')->findOrFail($id);

        return DocumentTypeMapper::toDomain($documentType);
    }
}
