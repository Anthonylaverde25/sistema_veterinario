<?php

namespace App\Application\Stores\Services;

use App\Application\Stores\UseCases\CreateStoreUseCase;
use App\Application\Stores\UseCases\IndexStoresUseCase;
use App\Application\Stores\UseCases\RemoveAddressToStoreUseCase;
use App\Application\Stores\UseCases\ShowStoreUseCase;
use App\Application\Stores\UseCases\ToggleStoreStatusUseCase;
use App\Application\Stores\UseCases\UpdateStoreUseCase;
use App\Domain\Entities\Stores\DTOs\CreateStoreData;
use App\Domain\Entities\Stores\DTOs\UpdateStoreData;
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
    ) {}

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
