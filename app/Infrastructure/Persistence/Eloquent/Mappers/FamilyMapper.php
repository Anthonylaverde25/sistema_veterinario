<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Family\Family;
use App\Models\Family as EloquentFamily;

class FamilyMapper
{
    public static function toDomain(EloquentFamily $eloquentFamily): Family
    {
        return Family::fromPrimitives($eloquentFamily);
    }

    public static function toEloquent(Family $family): EloquentFamily
    {
        // This method might be less used now that we have toPrimitives, but keep it if needed for reverse mapping manually
        // However, TaxRate didn't use this explicitly in the repository shown previously, it used create/update with primitives.
        // But for completeness and existing interface matching:
        $eloquentFamily = new EloquentFamily();
        if ($family->getId()) {
            $eloquentFamily->id = $family->getId();
        }
        $data = $family->toPrimitives();
        $eloquentFamily->company_id = $data['company_id'];
        $eloquentFamily->tax_rate_id = $data['tax_rate_id'];
        $eloquentFamily->name = $data['name'];
        $eloquentFamily->percentage = $data['percentage'];
        $eloquentFamily->is_active = $data['is_active'];

        return $eloquentFamily;
    }
}
