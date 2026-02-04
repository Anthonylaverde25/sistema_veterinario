<?php

namespace App\Application\Stores\UseCases;

use App\Domain\Interfaces\Stores\StoreRepositoryInterface;

class IndexStoresUseCase
{
    public function __construct(
        private StoreRepositoryInterface $repository
    ) {
    }

    public function __invoke(): array
    {
        return $this->repository->index();
    }
}
