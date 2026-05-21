<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Partner;

use App\Domain\Entities\Partner\Partner;
use App\Domain\Enums\TaxRelationType;
use App\Domain\Interfaces\Partner\PartnerRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\PartnerMapper;
use App\Infrastructure\Persistence\Eloquent\Traits\SyncsEloquentRelations;
use App\Models\Partner as EloquentPartner;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentPartnerRepositoryCrud implements PartnerRepositoryInterface
{
    use SyncsEloquentRelations;

    private const RELATIONS = [
        'roles',
        'addresses',
        'contacts',
        'paymentMethod',
        'bankAccounts',
        'saleTaxes',
        'purchaseTaxes',
    ];

    public function index(?string $type = null, ?string $search = null): Collection
    {
        $query = EloquentPartner::forActiveCompany();

        if ($type) {
            $roles = match ($type) {
                'customer' => ['client', 'customer'],
                'vendor' => ['provider', 'supplier', 'vendor'],
                'prospect' => ['prospect'],
                default => [$type]
            };

            $query->whereHas('roles', fn ($q) => $q->whereIn('role', $roles)->where('status', 'active'));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('comercial_name', 'like', "%{$search}%")
                    ->orWhere('vat_number', 'like', "%{$search}%")
                    ->orWhere('cif', 'like', "%{$search}%");
            });
        }

        $partners = $query->with(self::RELATIONS)->get();

        return $partners->map(fn (EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function suppliers(): Collection
    {
        $partners = EloquentPartner::forActiveCompany()
            ->whereHas('roles', fn ($q) => $q
                ->whereIn('role', ['supplier', 'provider'])
                ->where('status', 'active'))
            ->with(self::RELATIONS)
            ->get();

        return $partners->map(fn (EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function show(int $id): ?Partner
    {
        $partner = EloquentPartner::with(self::RELATIONS)
            ->find($id);

        if (! $partner) {
            return null;
        }

        return PartnerMapper::toDomain($partner);
    }

    public function create(Partner $entity): Partner
    {
        return DB::transaction(function () use ($entity) {
            $partner = EloquentPartner::create($entity->toPrimitives());

            // Sync Roles
            if (! empty($entity->getRawRoles())) {
                foreach ($entity->getRawRoles() as $roleData) {
                    $partner->roles()->create([
                        'role' => $roleData,
                        'status' => 'active',
                    ]);
                }
            }

            $this->createRelated($partner, 'addresses', $entity->getRawAddresses());
            $this->createRelated($partner, 'contacts', $entity->getRawContacts());
            $this->createRelated($partner, 'bankAccounts', $entity->getRawBankAccounts());

            $this->syncTaxes($partner, $entity->getRawSaleTaxIds(), $entity->getRawPurchaseTaxIds());

            return PartnerMapper::toDomain($partner->fresh(self::RELATIONS));
        });
    }

    public function update(Partner $entity): Partner
    {
        return DB::transaction(function () use ($entity) {
            $partner = EloquentPartner::findOrFail($entity->getId());
            $partner->update(array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value)));

            // Roles Sync
            if (! is_null($entity->getRawRoles())) {
                $partner->roles()->delete();
                foreach ($entity->getRawRoles() as $roleData) {
                    $partner->roles()->create([
                        'role' => is_array($roleData) ? ($roleData['role'] ?? 'client') : $roleData,
                        'status' => is_array($roleData) ? ($roleData['status'] ?? 'active') : 'active',
                    ]);
                }
            }

            // Sync Relationships
            if (! is_null($entity->getRawAddresses())) {
                $this->syncOneToMany($partner, 'addresses', $entity->getRawAddresses());
            }

            if (! is_null($entity->getRawContacts())) {
                $this->syncOneToMany($partner, 'contacts', $entity->getRawContacts());
            }

            if (! is_null($entity->getRawBankAccounts())) {
                $this->syncOneToMany($partner, 'bankAccounts', $entity->getRawBankAccounts());
            }

            $this->syncTaxes($partner, $entity->getRawSaleTaxIds(), $entity->getRawPurchaseTaxIds());

            return PartnerMapper::toDomain($partner->fresh(self::RELATIONS));
        });
    }

    public function delete(int $id): bool
    {
        return EloquentPartner::destroy($id) > 0;
    }

    private function syncTaxes(EloquentPartner $partner, ?array $saleTaxIds, ?array $purchaseTaxIds): void
    {
        // Helper to sync specific tax type
        $syncType = function ($taxIds, $type) use ($partner) {
            if (! is_null($taxIds)) {
                $partner->taxes()->wherePivot('type', $type)->detach();
                if (! empty($taxIds)) {
                    $partner->taxes()->attach($taxIds, ['type' => $type]);
                }
            }
        };

        $syncType($saleTaxIds, TaxRelationType::SALE->value);
        $syncType($purchaseTaxIds, TaxRelationType::PURCHASE->value);
    }
}
