<?php

namespace App\Services;

use App\Domain\Interfaces\Currency\CurrencyRepositoryInterface;
use Illuminate\Support\Collection;

class CurrencyService
{
    public function __construct(
        private readonly CurrencyRepositoryInterface $currencyRepository
    ) {
    }

    public function index(): Collection
    {
        return $this->currencyRepository->index();
    }
}
