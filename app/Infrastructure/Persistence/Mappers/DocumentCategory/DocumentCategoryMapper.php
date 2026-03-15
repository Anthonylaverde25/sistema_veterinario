<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\DocumentCategory;

use App\Domain\Entities\DocumentCategories\DocumentCategory;
use App\Models\DocumentCategory as EloquentDocumentCategory;

class DocumentCategoryMapper
{
    public static function toDomain(EloquentDocumentCategory $model): DocumentCategory
    {
        return DocumentCategory::fromPrimitives($model);
    }

    public static function toEloquent(DocumentCategory $entity): EloquentDocumentCategory
    {
        $data = $entity->toPrimitives();
        $id = $data['id'] ?? null;
        unset($data['id']);

        if ($id) {
            $model = EloquentDocumentCategory::findOrFail($id);
            $model->fill($data);

            return $model;
        }

        return new EloquentDocumentCategory($data);
    }
}
