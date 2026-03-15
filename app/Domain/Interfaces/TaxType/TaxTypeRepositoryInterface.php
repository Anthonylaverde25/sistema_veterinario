<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\TaxType;

use App\Domain\Entities\TaxType\TaxType;

interface TaxTypeRepositoryInterface
{
    public function index(): array;

    public function show(int $id): TaxType;

    public function create(TaxType $taxType): TaxType;

    public function update(TaxType $taxType): TaxType;

    public function delete(int $id): bool;
}
