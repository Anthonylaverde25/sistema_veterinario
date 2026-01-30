<?php

namespace App\Http\Resources\Companies;

use App\Domain\Entities\Companies\Company;
use App\Models\Company as EloquentCompany;
use App\Http\Resources\Addresses\AddressResource;
use App\Http\Resources\Contacts\ContactResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function __construct($resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'company';

    public function toArray(Request $request): array
    {
        /** @var Company $company */
        $company = $this->resource;

        // Handle if resource is already an Eloquent model with relationships
        // Handle if resource is already an Eloquent model with relationships
        if ($company instanceof EloquentCompany) {
            return [
                'id' => $company->id,
                'name' => $company->name,
                'cif' => $company->cif,
                'website' => $company->website,
                'brand_color' => $company->brand_color,
                'addresses' => AddressResource::collection($company->addresses),
                'contacts' => ContactResource::collection($company->contacts),
            ];
        }

        // Handle Domain Entity (doesn't have loaded relationships)
        return [
            'id' => $company->getId(),
            'name' => $company->getName(),
            'cif' => $company->getCif(),
            'website' => $company->getWebsite(),
            'brand_color' => $company->getBrandColor(),
            'addresses' => AddressResource::collection($company->getAddresses()),
            'contacts' => ContactResource::collection($company->getContacts()),
        ];
    }
}
