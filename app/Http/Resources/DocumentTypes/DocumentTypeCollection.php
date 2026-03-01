<?php

namespace App\Http\Resources\DocumentTypes;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DocumentTypeCollection extends ResourceCollection
{
    public static $wrap = 'document_types';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($documentType) {
            return [
                'id' => $documentType->getId(),
                'name' => $documentType->getName(),
                'code' => $documentType->getCode(),
                'description' => $documentType->getDescription(),
                'module' => $documentType->getModule(),
                'settings' => $documentType->getSettings(),
                'sort_order' => $documentType->getSortOrder(),
                'is_active' => $documentType->getIsActive(),
            ];
        })->toArray();
    }
}
