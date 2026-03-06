<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\DocumentType;

use App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryActionInterface;
use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Infrastructure\Persistence\Mappers\DocumentType\DocumentTypeMapper;
use App\Models\DocumentType as EloquentDocumentType;

class EloquentDocumentTypeRepositoryAction implements DocumentTypeRepositoryActionInterface
{
    public function indexByModule(string $module): array
    {
        $documentTypes = EloquentDocumentType::with('statuses')->where('module', $module)->get();
        return $documentTypes->map(fn(EloquentDocumentType $type) => DocumentTypeMapper::toDomain($type))->toArray();
    }
}