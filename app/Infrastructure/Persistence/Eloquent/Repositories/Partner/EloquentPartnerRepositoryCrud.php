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
            ->with(['roles', 'addresses', 'contacts', 'paymentMethod'])
            ->get();

        return $partners->map(fn(EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function show(int $id): ?Partner
    {
        $partner = EloquentPartner::with(['roles', 'addresses', 'contacts', 'paymentMethod'])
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

        // Handling Addresses/Contacts would go here if passed in DTO

        return PartnerMapper::toDomain($partner->fresh(['roles', 'addresses', 'contacts']));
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

        return PartnerMapper::toDomain($partner->fresh(['roles', 'addresses', 'contacts']));
    }

    public function delete(int $id): bool
    {
        return EloquentPartner::destroy($id) > 0;
    }
}
