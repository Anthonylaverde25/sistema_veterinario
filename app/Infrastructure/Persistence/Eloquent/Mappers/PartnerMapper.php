<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Partner\Partner;
use App\Models\Partner as EloquentPartner;
use Illuminate\Database\Eloquent\Collection;

class PartnerMapper
{
    public static function toDomain(EloquentPartner $partner): Partner
    {
        return Partner::fromPrimitives(
            id: $partner->id,
            company_id: $partner->company_id,
            name: $partner->name,
            comercial_name: $partner->comercial_name,
            vat_number: $partner->vat_number,
            cif: $partner->cif,
            payment_method_id: $partner->payment_method_id,
            roles: $partner->relationLoaded('roles') ? $partner->roles : new Collection(),
            addresses: $partner->relationLoaded('addresses') ? $partner->addresses : new Collection(),
            contacts: $partner->relationLoaded('contacts') ? $partner->contacts : new Collection()
        );
    }

    public static function toEloquent(Partner $partner): EloquentPartner
    {
        $eloquentPartner = new EloquentPartner();
        $eloquentPartner->id = $partner->id;
        $eloquentPartner->company_id = $partner->company_id;
        $eloquentPartner->name = $partner->name;
        $eloquentPartner->comercial_name = $partner->comercial_name;
        $eloquentPartner->vat_number = $partner->vat_number;
        $eloquentPartner->cif = $partner->cif;
        $eloquentPartner->payment_method_id = $partner->payment_method_id;

        return $eloquentPartner;
    }
}
