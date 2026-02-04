<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Entities\Stores\DTOs\UpdateStoreData;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;
use App\Domain\Entities\Stores\Store;

class UpdateStoreUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id, UpdateStoreData $data): Store
    {
        $currentStore = $this->repository->findByIdOrFail($id);
        $updatedStore = $currentStore->updateFrom($data);
        return $this->repository->update($updatedStore);
    }
}
