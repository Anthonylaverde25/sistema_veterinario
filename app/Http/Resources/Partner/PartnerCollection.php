<?php

namespace App\Http\Resources\Partner;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PartnerCollection extends ResourceCollection
{
    public static $wrap = 'partners';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($p) {
            return [
                'id' => $p->getId(),
                'name' => $p->getName(),
                'comercial_name' => $p->getComercialName(),
                'address' => $p->getAddresses(),
                'cif' => $p->getCif(),
                'vat_number' => $p->getVatNumber(),
                'payment_method_id' => $p->getPaymentMethodId(),
                'currency_id' => $p->getCurrencyId(),
                'type' => $p->getType()->value,
                'credit_available' => $p->isCreditAvailable(),
                'grouped_billing' => $p->isGroupedBilling(),
                'contact' => $p->getContacts(),
                'roles' => $p->getRoles()->map(fn ($role) => [
                    'role' => $role->role,
                    'status' => $role->status,
                ]),
                'bank_accounts' => $p->getBankAccounts(),
                'sale_taxes' => $p->getSaleTaxes()->map(fn ($tax) => [
                    'id' => $tax->id,
                    'name' => $tax->name,
                    'percentage' => $tax->percentage,
                ]),
                'purchase_taxes' => $p->getPurchaseTaxes()->map(fn ($tax) => [
                    'id' => $tax->id,
                    'name' => $tax->name,
                    'percentage' => $tax->percentage,
                ]),
                'created_at' => $p->getCreatedAt(),
                'updated_at' => $p->getUpdatedAt(),
            ];
        })->toArray();
    }
}
