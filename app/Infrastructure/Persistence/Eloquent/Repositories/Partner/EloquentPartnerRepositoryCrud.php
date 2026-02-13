<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Entities\Partner\Partner;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\PartnerMapper;
use App\Models\Partner as EloquentPartner;
use Illuminate\Support\Collection;

class EloquentPartnerRepositoryCrud implements PartnerRepositoryInterface
{
    public function index(): Collection
    {
        $partners = EloquentPartner::forActiveCompany()
            ->with(['roles', 'addresses', 'contacts', 'paymentMethod', 'bankAccounts', 'saleTaxes', 'purchaseTaxes'])
            ->get();

        return $partners->map(fn(EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function show(int $id): ?Partner
    {
        $partner = EloquentPartner::with(['roles', 'addresses', 'contacts', 'paymentMethod', 'bankAccounts', 'saleTaxes', 'purchaseTaxes'])
            ->find($id);

        if (!$partner) {
            return null;
        }

        return PartnerMapper::toDomain($partner);
    }

    public function create(CreatePartnerData $data): Partner
    {
        $partnerDomain = Partner::create($data);

        $partner = EloquentPartner::create($partnerDomain->toPrimitives());

        // Sync Roles
        if (!empty($data->roles)) {
            foreach ($data->roles as $roleData) {
                // Assuming roleData structure or simple string array. 
                // If simple array of roles ['client', 'provider']:
                $partner->roles()->create([
                    'role' => $roleData,
                    'status' => 'active'
                ]);
            }
        }

        // Handling Addresses
        if (!empty($data->addresses)) {
            foreach ($data->addresses as $addressData) {
                // Remove null values to let DB defaults work or avoid errors
                $addressData = array_filter($addressData, fn($value) => !is_null($value));
                if (!empty($addressData)) {
                    $partner->addresses()->create($addressData);
                }
            }
        }

        // Handling Contacts
        if (!empty($data->contacts)) {
            foreach ($data->contacts as $contactData) {
                $contactData = array_filter($contactData, fn($value) => !is_null($value));
                if (!empty($contactData)) {
                    $partner->contacts()->create($contactData);
                }
            }
        }

        // Handling Bank Accounts
        if (!empty($data->bankAccounts)) {
            foreach ($data->bankAccounts as $bankData) {
                // Remove null values
                $bankData = array_filter($bankData, fn($value) => !is_null($value));
                if (!empty($bankData)) {
                    $partner->bankAccounts()->create($bankData);
                }
            }
        }

        // Handling Taxes
        if (!empty($data->sale_tax_ids)) {
            $partner->taxes()->attach($data->sale_tax_ids, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);
        }
        if (!empty($data->purchase_tax_ids)) {
            $partner->taxes()->attach($data->purchase_tax_ids, ['type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value]);
        }

        return PartnerMapper::toDomain($partner->fresh(['roles', 'addresses', 'contacts', 'bankAccounts', 'saleTaxes', 'purchaseTaxes']));
    }

    public function update(int $id, UpdatePartnerData $data): Partner
    {
        $partner = EloquentPartner::findOrFail($id);
        $partnerDomain = PartnerMapper::toDomain($partner);
        $partnerDomain = $partnerDomain->updateFrom($data);

        $partner->update(array_filter($partnerDomain->toPrimitives(), fn($value) => !is_null($value)));

        if (!is_null($data->roles)) {
            // Logic to sync roles if needed. Complex for updates. 
            // For now, simpler implementation usually just adds keys.
            // We can implement a sync logic later if required.
        }

        // Handling Bank Accounts
        if (!is_null($data->bankAccounts)) {
            // Get IDs from payload to identify which ones to keep/update
            $payloadIds = [];
            foreach ($data->bankAccounts as $bankData) {
                if (isset($bankData['id']) && $bankData['id']) {
                    $payloadIds[] = $bankData['id'];
                }
            }

            // Get existing IDs from DB
            $existingIds = $partner->bankAccounts()->pluck('id')->toArray();

            // Identify IDs to delete (Existing - Payload)
            $idsToDelete = array_diff($existingIds, $payloadIds);

            if (!empty($idsToDelete)) {
                $partner->bankAccounts()->whereIn('id', $idsToDelete)->delete();
            }

            foreach ($data->bankAccounts as $bankData) {
                // Remove null values
                $bankData = array_filter($bankData, fn($value) => !is_null($value));
                if (empty($bankData))
                    continue;

                if (isset($bankData['id']) && $bankData['id']) {
                    // Update existing
                    $bankAccount = $partner->bankAccounts()->find($bankData['id']);
                    if ($bankAccount) {
                        $bankAccount->update($bankData);
                    }
                } else {
                    // Create new
                    $partner->bankAccounts()->create($bankData);
                }
            }
        }

        // Handling Taxes
        if (!is_null($data->sale_tax_ids)) {
            $partner->taxes()->wherePivot('type', \App\Domain\Enums\TaxRelationType::SALE->value)->detach();
            if (!empty($data->sale_tax_ids)) {
                $partner->taxes()->attach($data->sale_tax_ids, ['type' => \App\Domain\Enums\TaxRelationType::SALE->value]);
            }
        }

        if (!is_null($data->purchase_tax_ids)) {
            $partner->taxes()->wherePivot('type', \App\Domain\Enums\TaxRelationType::PURCHASE->value)->detach();
            if (!empty($data->purchase_tax_ids)) {
                $partner->taxes()->attach($data->purchase_tax_ids, ['type' => \App\Domain\Enums\TaxRelationType::PURCHASE->value]);
            }
        }

        return PartnerMapper::toDomain($partner->fresh(['roles', 'addresses', 'contacts', 'bankAccounts', 'saleTaxes', 'purchaseTaxes']));
    }

    public function delete(int $id): bool
    {
        return EloquentPartner::destroy($id) > 0;
    }
}
