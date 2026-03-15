<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\TaxRate;

use App\Domain\Entities\TaxRate\TaxRate;

interface TaxRateRepositoryInterface
{
    public function index(): array;

    /**
     * @param  int[]  $ids
     * @return TaxRate[]
     */
    public function findByIds(array $ids): array;

    public function show(int $id): TaxRate;

    public function create(TaxRate $taxRate): TaxRate;

    public function update(TaxRate $taxRate): TaxRate;

    public function delete(int $id): bool;
}
