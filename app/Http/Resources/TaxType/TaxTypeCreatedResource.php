<?php

namespace App\Http\Resources\TaxType;

use App\Domain\Entities\TaxType\TaxType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaxTypeCreatedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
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
        ];
    }
}
