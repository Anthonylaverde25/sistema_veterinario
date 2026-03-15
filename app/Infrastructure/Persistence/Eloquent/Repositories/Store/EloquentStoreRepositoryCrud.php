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
        return EloquentStore::destroy($id) > 0;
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
