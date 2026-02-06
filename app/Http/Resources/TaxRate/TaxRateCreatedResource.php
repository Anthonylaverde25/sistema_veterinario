<?php

namespace App\Http\Resources\TaxRate;

use App\Domain\Entities\TaxRate\TaxRate;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

use App\Http\Resources\TaxType\TaxTypeResource;

class TaxRateCreatedResource extends JsonResource
{
    public static $wrap = 'tax_rate';
    public function toArray(Request $request): array
    {
        /** @var TaxRate $taxRate */
        $taxRate = $this->resource;

        return [
            'id' => $taxRate->getId(),
            'company_id' => $taxRate->getCompanyId(),
            'tax_type_id' => $taxRate->getTaxTypeId(),
            'name' => $taxRate->getName(),
            'percentage' => $taxRate->getPercentage(),
            'tax_type' => $taxRate->getTaxType() ? new TaxTypeResource($taxRate->getTaxType()) : null,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Tax rate created successfully',
        ];
    }
}
