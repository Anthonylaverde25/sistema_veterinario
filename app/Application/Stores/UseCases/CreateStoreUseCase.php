<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Entities\Stores\DTOs\CreateStoreData;
use App\Domain\Entities\Stores\Store;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;

class CreateStoreUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {}

    public function __invoke(CreateStoreData $data): Store
    {
        return \Illuminate\Support\Facades\DB::transaction(function () use ($data) {
            $settings = \App\Models\CompanySetting::where('company_id', $data->companyId)->first();
            $maxStores = $settings ? $settings->max_stores : 1;

            $currentStoresCount = \App\Models\Store::where('company_id', $data->companyId)->count();

            if ($currentStoresCount >= $maxStores) {
                throw new \Exception('Store limit exceeded for this company settings.');
            }

            $storeEntity = Store::create($data);
            $createdStore = $this->repository->create($storeEntity);

            if ($settings && ($currentStoresCount === 0 || is_null($settings->default_store_id))) {
                $settings->update(['default_store_id' => $createdStore->getId()]);
            }

            return $createdStore;
        });
    }
}
