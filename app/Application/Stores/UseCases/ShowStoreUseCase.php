<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Entities\Stores\Store;
use App\Domain\Interfaces\Stores\StoreRepositoryInterface;

class ShowStoreUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): Store
    {
        return $this->repository->show($id);
    }
}
