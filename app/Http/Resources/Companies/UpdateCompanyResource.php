<?php

namespace App\Http\Resources\Companies;

use App\Domain\Entities\Companies\Company;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UpdateCompanyResource extends JsonResource
{
    public static $wrap = 'company';

    public function toArray(Request $request): array
    {
        /** @var Company $company */
        $company = $this->resource;

        return [
            'id' => $company->getId(),
            'name' => $company->getName(),
            'cif' => $company->getCif(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Company updated successfully',
        ];
    }
}
