<?php

namespace App\Domain\Services\Document;

use App\Models\Partner as EloquentPartner;

class PartnerSnapshotService
{
    /**
     * Resuelve y genera el snapshot (foto fija) de los datos del Partner
     */
    public function generateSnapshots(?int $partnerId): array
    {
        if (! $partnerId) {
            return [null, null];
        }

        $partner = EloquentPartner::with(['addresses'])->findOrFail($partnerId);

        $partnerSnapshot = [
            'name' => $partner->name,
            'vat_number' => $partner->vat_number,
            'email' => $partner->email,
        ];

        $address = $partner->addresses->where('is_primary', true)->first()
            ?? $partner->addresses->first();

        $billingSnapshot = $address ? [
            'address' => $address->address,
            'city' => $address->city,
            'postal_code' => $address->postal_code,
            'country' => $address->country,
        ] : [];

        return [$partnerSnapshot, $billingSnapshot];
    }
}
