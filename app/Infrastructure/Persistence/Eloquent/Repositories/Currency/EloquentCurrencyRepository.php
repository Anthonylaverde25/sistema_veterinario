<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Currency;

use App\Domain\Interfaces\Currency\CurrencyRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\CurrencyMapper;
use App\Models\Currency as EloquentCurrency;
use Illuminate\Support\Collection;

class EloquentCurrencyRepository implements CurrencyRepositoryInterface
{
    public function index(): Collection
    {
        $currencies = EloquentCurrency::all();

        return $currencies->map(function ($currency) {
            return CurrencyMapper::toDomain($currency);
        });
    }
}
