<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\ExchangeRate;

use App\Domain\Interfaces\ExchangeRate\ExchangeRateRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\ExchangeRateMapper;
use App\Models\ExchangeRate as EloquentExchangeRate;
use Illuminate\Support\Collection;

class EloquentExchangeRateRepository implements ExchangeRateRepositoryInterface
{
    public function index(): Collection
    {
        $exchangeRates = EloquentExchangeRate::all();

        return $exchangeRates->map(function ($exchangeRate) {
            return ExchangeRateMapper::toDomain($exchangeRate);
        });
    }

    public function getByCompany(int $companyId): Collection
    {
        $exchangeRates = EloquentExchangeRate::where('company_id', $companyId)->get();

        return $exchangeRates->map(function ($exchangeRate) {
            return ExchangeRateMapper::toDomain($exchangeRate);
        });
    }
}
