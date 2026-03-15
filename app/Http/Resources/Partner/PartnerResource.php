<?php

namespace App\Http\Resources\Partner;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PartnerResource extends JsonResource
{
    public static $wrap = 'partner';

    public function toArray(Request $request): array
    {
        $partner = $this->resource;

        return [
            'id' => $partner->getId(),
            'company_id' => $partner->getCompanyId(),
            'name' => $partner->getName(),
            'comercial_name' => $partner->getComercialName(),
            'vat_number' => $partner->getVatNumber(),
            'cif' => $partner->getCif(),
            'payment_method_id' => $partner->getPaymentMethodId(),
            'currency_id' => $partner->getCurrencyId(),
            'type' => $partner->getType()->value,
            'credit_available' => $partner->isCreditAvailable(),
            'grouped_billing' => $partner->isGroupedBilling(),
            'roles' => $partner->getRoles()->map(fn ($role) => [
                'role' => $role->role,
                'status' => $role->status,
            ]),
            'address' => $partner->getAddresses(), // Can be resources too if needed
            'contact' => $partner->getContacts(),
            'bank_accounts' => $partner->getBankAccounts(),
            'sale_taxes' => $partner->getSaleTaxes()->map(fn ($tax) => [
                'id' => $tax->id,
                'name' => $tax->name,
                'percentage' => $tax->percentage,
            ]),
            'purchase_taxes' => $partner->getPurchaseTaxes()->map(fn ($tax) => [
                'id' => $tax->id,
                'name' => $tax->name,
                'percentage' => $tax->percentage,
            ]),
            'created_at' => $partner->getCreatedAt(),
            'updated_at' => $partner->getUpdatedAt(),
        ];
    }
}
