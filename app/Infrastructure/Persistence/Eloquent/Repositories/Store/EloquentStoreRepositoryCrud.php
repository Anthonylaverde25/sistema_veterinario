<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Store;

use App\Domain\Entities\Stores\Store;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Store\StoreMapper;
use App\Models\Company as EloquentCompany;
use App\Models\Store as EloquentStore;

class EloquentStoreRepositoryCrud implements StoreRepositoryInterface
{
    public function index(): array
    {

        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();
        $stores = $activeCompany->stores()->with('addresses')->get();

        return $stores->map(fn (EloquentStore $store) => StoreMapper::toDomain($store))->toArray();
    }

    public function show(int $id): Store
    {
        $store = EloquentStore::with('addresses')->findOrFail($id);

        return StoreMapper::toDomain($store);
    }

    public function create(Store $store): Store
    {
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();

        $eloquentModel = $activeCompany->stores()->create(
            $store->toPrimitives()
        );

        // Create addresses from raw arrays
        foreach ($store->getAddresses() as $addressData) {
            $eloquentModel->addresses()->create($addressData);
        }

        if (! empty($store->getAddresses())) {
            $eloquentModel->load('addresses');
        }

        return StoreMapper::toDomain($eloquentModel);
    }

    public function update(Store $store): Store
    {
        $eloquentModel = EloquentStore::findOrFail($store->getId());
        $eloquentModel->update($store->toPrimitives());

        // Handle address updates
        if (! empty($store->getAddresses())) {
            $addressEntity = $store->getAddresses()[0];
            $addressData = is_array($addressEntity) ? $addressEntity : $addressEntity->toPrimitives();

            // Get existing address or create new one
            $existingAddress = $eloquentModel->addresses()->first();

            if ($existingAddress) {
                // Update existing address
                $existingAddress->update($addressData);
            } else {
                // Create new address
                $eloquentModel->addresses()->create($addressData);
            }
        }

        $eloquentModel->load('addresses');

        return StoreMapper::toDomain($eloquentModel);
    }

    public function destroy(int $id): bool
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($id) {
            $store = EloquentStore::find($id);
            if (! $store) {
                return false;
            }

            $companyId = $store->company_id;
            $deleted = $store->delete();

            if ($deleted) {
                $settings = \App\Models\CompanySetting::where('company_id', $companyId)->first();
                if ($settings) {
                    $remainingStores = EloquentStore::where('company_id', $companyId)->get();

                    if ($remainingStores->count() === 1) {
                        $settings->update(['default_store_id' => $remainingStores->first()->id]);
                    } elseif ($remainingStores->count() === 0 || $settings->default_store_id === $id) {
                        $settings->update(['default_store_id' => null]);
                    }
                }
            }

            return $deleted;
        });
    }

    public function findByIdOrFail(int $id): Store
    {
        $eloquentModel = EloquentStore::findOrFail($id);

        return StoreMapper::toDomain($eloquentModel);
    }

    public function getByCompanyId(int $companyId): array
    {
        $stores = EloquentStore::where('company_id', $companyId)->get();

        return $stores->map(fn (EloquentStore $store) => StoreMapper::toDomain($store))->toArray();
    }
}
