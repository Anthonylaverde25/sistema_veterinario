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
        $data = $entity->toPrimitives();
        $id = $entity->getId();

        if ($id) {
            $model = EloquentDocumentType::findOrFail($id);
            $model->fill($data);

            return $model;
        }

        return new EloquentDocumentType($data);
    }
}
