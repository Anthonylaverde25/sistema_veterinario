<?php

namespace App\Http\Resources\Family;

use App\Domain\Entities\Family\Family;
use App\Http\Resources\TaxRate\TaxRateResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FamilyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        /** @var Family $family */
        $family = $this->resource;

        return [
            'id' => $family->getId(),
            'company_id' => $family->getCompanyId(),
            'tax_rate_id' => $family->getTaxRateId(),
            'name' => $family->getName(),
            'percentage' => $family->getPercentage(),
            'is_active' => $family->isActive(),
            'tax_rate' => $family->getTaxRate() ? new TaxRateResource($family->getTaxRate()) : null,
        ];
    }
}
