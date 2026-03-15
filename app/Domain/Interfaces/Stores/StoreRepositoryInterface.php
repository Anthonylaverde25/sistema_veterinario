<?php

namespace App\Domain\Interfaces\Stores;

use App\Domain\Entities\Stores\Store;

interface StoreRepositoryInterface
{
    public function index(): array;

    public function show(int $id): Store;

    public function create(Store $store): Store;

    public function update(Store $store): Store;

    public function destroy(int $id): bool;

    public function findByIdOrFail(int $id): Store;

    public function getByCompanyId(int $companyId): array;
}
