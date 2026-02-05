<?php
declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\DocumentType;

use App\Domain\Entities\DocumentTypes\DocumentType;
use App\Models\DocumentType as EloquentDocumentType;

class DocumentTypeMapper
{
    public static function toDomain(EloquentDocumentType $model): DocumentType
    {
        return DocumentType::fromPrimitives($model);
    }

    public static function toEloquent(DocumentType $entity): EloquentDocumentType
    {
        return $entity->toEntity();
    }
}
