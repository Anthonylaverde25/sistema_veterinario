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
            currency_id: $partner->currency_id,
            type: $partner->type,
            credit_available: (bool) $partner->credit_available,
            grouped_billing: (bool) $partner->grouped_billing,
            roles: $partner->relationLoaded('roles') ? $partner->roles : new Collection(),
            addresses: $partner->relationLoaded('addresses') ? $partner->addresses : new Collection(),
            contacts: $partner->relationLoaded('contacts') ? $partner->contacts : new Collection(),
            bankAccounts: $partner->relationLoaded('bankAccounts') ? $partner->bankAccounts : new Collection(),
            saleTaxes: $partner->relationLoaded('saleTaxes') ? $partner->saleTaxes : new Collection(),
            purchaseTaxes: $partner->relationLoaded('purchaseTaxes') ? $partner->purchaseTaxes : new Collection(),
            created_at: $partner->created_at?->format('Y-m-d H:i:s'),
            updated_at: $partner->updated_at?->format('Y-m-d H:i:s')
        );
    }

    public static function toEloquent(Partner $partner): EloquentPartner
    {
        $eloquentPartner = new EloquentPartner();
        $eloquentPartner->id = $partner->getId();
        $eloquentPartner->company_id = $partner->getCompanyId();
        $eloquentPartner->name = $partner->getName();
        $eloquentPartner->comercial_name = $partner->getComercialName();
        $eloquentPartner->vat_number = $partner->getVatNumber();
        $eloquentPartner->cif = $partner->getCif();
        $eloquentPartner->payment_method_id = $partner->getPaymentMethodId();
        $eloquentPartner->currency_id = $partner->getCurrencyId();
        $eloquentPartner->type = $partner->getType();
        $eloquentPartner->credit_available = $partner->isCreditAvailable();
        $eloquentPartner->grouped_billing = $partner->isGroupedBilling();

        return $eloquentPartner;
    }
}
