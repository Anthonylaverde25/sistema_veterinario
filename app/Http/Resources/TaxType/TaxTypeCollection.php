<?php

namespace App\Http\Resources\TaxType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TaxTypeCollection extends ResourceCollection
{

    public static $wrap = 'tax_types';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($taxType) {
            return [
                'id' => $taxType->getId(),
                'company_id' => $taxType->getCompanyId(),
                'name' => $taxType->getName(),
                'code' => $taxType->getCode(),
                'description' => $taxType->getDescription(),
                'is_active' => $taxType->getIsActive(),
                'operation' => $taxType->getOperation()->value,
                'operation_label' => $taxType->getOperation()->label(),
            ];
        })->toArray();
    }
}
