<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Entities\Stores\DTOs\CreateStoreData;
use App\Domain\Entities\Stores\Store;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;

class CreateStoreUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {
    }

    public function __invoke(CreateStoreData $data): Store
    {
        $store = Store::create($data);
        return $this->repository->create($store);
    }
}
