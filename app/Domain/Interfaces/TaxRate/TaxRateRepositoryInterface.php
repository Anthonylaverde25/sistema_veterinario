<?php
declare(strict_types=1);

namespace App\Domain\Interfaces\TaxRate;

use App\Domain\Entities\TaxRate\TaxRate;

interface TaxRateRepositoryInterface
{
    public function index(): array;

    public function show(int $id): TaxRate;

    public function create(TaxRate $taxRate): TaxRate;

    public function update(TaxRate $taxRate): TaxRate;

    public function delete(int $id): bool;
}
