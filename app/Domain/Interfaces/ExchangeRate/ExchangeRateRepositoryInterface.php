<?php

namespace App\Domain\Interfaces\ExchangeRate;

use Illuminate\Support\Collection;

interface ExchangeRateRepositoryInterface
{
    public function index(): Collection;

    public function getByCompany(int $companyId): Collection;
}
