<?php

namespace App\Infrastructure\Persistence\Mappers\Company;

use App\Domain\Entities\Companies\Company;
use App\Models\Company as EloquentCompany;

class CompanyMapper
{
    public static function toDomain(EloquentCompany $eloquentCompany): Company
    {
        return Company::fromPrimitives($eloquentCompany);
    }

    public static function toEloquent(Company $company): array
    {
        return [
            'name' => $company->getName(),
            'cif' => $company->getCif(),
            'website' => $company->getWebsite(),
            'brand_color' => $company->getBrandColor(),
        ];
    }
}
