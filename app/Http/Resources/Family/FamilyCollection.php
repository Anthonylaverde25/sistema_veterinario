<?php

namespace App\Http\Resources\Family;


use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Http\Resources\TaxRate\TaxRateResource;

class FamilyCollection extends ResourceCollection
{
    public static $wrap = 'families';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($family) {
            return [
                'id' => $family->getId(),
                'company_id' => $family->getCompanyId(),
                'name' => $family->getName(),
                'percentage' => $family->getPercentage(),
                'is_active' => $family->isActive(),
                'tax_rates' => TaxRateResource::collection(collect($family->getTaxRates())),
            ];
        })->toArray();
    }
}
