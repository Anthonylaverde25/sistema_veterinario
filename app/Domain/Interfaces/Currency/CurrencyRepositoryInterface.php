<?php

namespace App\Domain\Interfaces\Currency;

use Illuminate\Support\Collection;

interface CurrencyRepositoryInterface
{
    public function index(): Collection;
}
