<?php

namespace App\Http\Resources\TaxRate;

use App\Http\Resources\TaxType\TaxTypeResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TaxRateCollection extends ResourceCollection
{
    public static $wrap = 'tax_rates';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($taxRate) {
            return [
                'id' => $taxRate->getId(),
                'company_id' => $taxRate->getCompanyId(),
                'tax_type_id' => $taxRate->getTaxTypeId(),
                'name' => $taxRate->getName(),
                'percentage' => $taxRate->getPercentage(),
                'tax_type' => $taxRate->getTaxType() ? new TaxTypeResource($taxRate->getTaxType()) : null,
            ];
        })->toArray();
    }
}
