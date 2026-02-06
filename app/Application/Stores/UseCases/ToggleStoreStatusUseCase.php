<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Interfaces\Stores\StoreRepositoryInterface;
use App\Domain\Interfaces\Stores\StoreRepositoryInterfaceAction;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ToggleStoreStatusUseCase
{
    public function __construct(
        private StoreRepositoryInterfaceAction $repositoryAction,
        private StoreRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        $store = $this->repository->show($id);

        if (!$store) {
            throw new ModelNotFoundException("Store not found with id {$id}");
        }

        $newStatus = !$store->isActive();

        return $this->repositoryAction->changeStatus($id, $newStatus);
    }
}
