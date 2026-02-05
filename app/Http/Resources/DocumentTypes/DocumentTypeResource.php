<?php

namespace App\Http\Resources\DocumentTypes;

use App\Domain\Entities\DocumentTypes\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentTypeResource extends JsonResource
{



    public static $wrap = 'document_type';
    public function toArray(Request $request): array
    {
        $documentType = $this->resource;

        return [
            'id' => $documentType->getId(),
            'name' => $documentType->getName(),
            'code' => $documentType->getCode(),
            'description' => $documentType->getDescription(),
            'category' => $documentType->getCategory(),
            'sort_order' => $documentType->getSortOrder(),
            'is_active' => $documentType->getIsActive(),
        ];
    }
}
