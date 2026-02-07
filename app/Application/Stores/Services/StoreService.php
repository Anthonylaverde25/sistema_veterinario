<?php

namespace App\Application\Stores\Services;

use App\Application\Stores\UseCases\{
    CreateStoreUseCase,
    UpdateStoreUseCase,
    ShowStoreUseCase,
    IndexStoresUseCase,
    ToggleStoreStatusUseCase,
    RemoveAddressToStoreUseCase
};
use App\Domain\Entities\Stores\DTOs\{CreateStoreData, UpdateStoreData};
use App\Domain\Entities\Stores\Store;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;

class StoreService
{
    public function __construct(
        private CreateStoreUseCase $createStoreUseCase,
        private UpdateStoreUseCase $updateStoreUseCase,
        private ShowStoreUseCase $showStoreUseCase,
        private IndexStoresUseCase $indexStoresUseCase,
        private ToggleStoreStatusUseCase $toggleStoreStatusUseCase,
        private RemoveAddressToStoreUseCase $removeAddressToStoreUseCase,
        private StoreRepositoryInterface $repository
    ) {
    }

    public function create(CreateStoreData $data): Store
    {
        return ($this->createStoreUseCase)($data);
    }

    public function update(int $id, UpdateStoreData $data): Store
    {
        return ($this->updateStoreUseCase)($id, $data);
    }

    public function show(int $id): Store
    {
        return ($this->showStoreUseCase)($id);
    }

    public function index(): array
    {
        return ($this->indexStoresUseCase)();
    }

    public function toggleStatus(int $id): bool
    {
        return $this->toggleStoreStatusUseCase->execute($id);
    }

    public function removeAddress(int $storeId, int $addressId): void
    {
        $this->removeAddressToStoreUseCase->execute($storeId, $addressId);
    }

    public function delete(int $id): bool
    {
        return $this->repository->destroy($id);
    }
}
