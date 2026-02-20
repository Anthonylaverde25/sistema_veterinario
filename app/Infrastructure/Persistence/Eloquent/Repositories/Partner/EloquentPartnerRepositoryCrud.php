<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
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
        'purchaseTaxes'
    ];

    public function index(): Collection
    {
        $partners = EloquentPartner::forActiveCompany()
            ->with(self::RELATIONS)
            ->get();

        return $partners->map(fn(EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function suppliers(): Collection
    {
        $partners = EloquentPartner::forActiveCompany()
            ->whereHas('roles', fn($q) => $q
                ->whereIn('role', ['supplier', 'provider'])
                ->where('status', 'active'))
            ->with(self::RELATIONS)
            ->get();

        return $partners->map(fn(EloquentPartner $partner) => PartnerMapper::toDomain($partner));
    }

    public function show(int $id): ?Partner
    {
        $partner = EloquentPartner::with(self::RELATIONS)
            ->find($id);

        if (!$partner) {
            return null;
        }

        return PartnerMapper::toDomain($partner);
    }

    public function create(CreatePartnerData $data): Partner
    {
        return DB::transaction(function () use ($data) {
            $partnerDomain = Partner::create($data);
            $partner = EloquentPartner::create($partnerDomain->toPrimitives());

            // Sync Roles
            if (!empty($data->roles)) {
                foreach ($data->roles as $roleData) {
                    $partner->roles()->create([
                        'role' => $roleData,
                        'status' => 'active'
                    ]);
                }
            }

            $this->createMorphologicals($partner, $data);
            $this->syncTaxes($partner, $data->sale_tax_ids, $data->purchase_tax_ids);
            return PartnerMapper::toDomain($partner->fresh(self::RELATIONS));
        });
    }

    public function update(int $id, UpdatePartnerData $data): Partner
    {
        return DB::transaction(function () use ($id, $data) {
            $partner = EloquentPartner::findOrFail($id);
            $partnerDomain = PartnerMapper::toDomain($partner);
            $partnerDomain = $partnerDomain->updateFrom($data);

            $partner->update(array_filter($partnerDomain->toPrimitives(), fn($value) => !is_null($value)));

            // Roles Sync (Placeholder for future logic implementation)
            if (!is_null($data->roles)) {
                // Implementation pending based on requirements
            }

            // Sync Relationships
            if (!is_null($data->bankAccounts)) {
                $this->syncOneToMany($partner, 'bankAccounts', $data->bankAccounts);
            }

            $this->syncTaxes($partner, $data->sale_tax_ids, $data->purchase_tax_ids);

            return PartnerMapper::toDomain($partner->fresh(self::RELATIONS));
        });
    }

    public function delete(int $id): bool
    {
        return EloquentPartner::destroy($id) > 0;
    }

    private function createMorphologicals(EloquentPartner $partner, CreatePartnerData $data): void
    {
        $this->createRelated($partner, 'addresses', $data->addresses);
        $this->createRelated($partner, 'contacts', $data->contacts);
        $this->createRelated($partner, 'bankAccounts', $data->bankAccounts);
    }

    private function syncTaxes(EloquentPartner $partner, ?array $saleTaxIds, ?array $purchaseTaxIds): void
    {
        // Helper to sync specific tax type
        $syncType = function ($taxIds, $type) use ($partner) {
            if (!is_null($taxIds)) {
                $partner->taxes()->wherePivot('type', $type)->detach();
                if (!empty($taxIds)) {
                    $partner->taxes()->attach($taxIds, ['type' => $type]);
                }
            }
        };

        $syncType($saleTaxIds, TaxRelationType::SALE->value);
        $syncType($purchaseTaxIds, TaxRelationType::PURCHASE->value);
    }
}
