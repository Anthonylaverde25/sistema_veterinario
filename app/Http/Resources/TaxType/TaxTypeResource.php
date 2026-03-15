<?php

namespace App\Http\Resources\TaxType;

use App\Domain\Entities\TaxType\TaxType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaxTypeResource extends JsonResource
{
    public static $wrap = 'tax_type';

    public function toArray(Request $request): array
    {
        /** @var TaxType $taxType */
        $taxType = $this->resource;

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
    }
}
