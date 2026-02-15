<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\ExchangeRate\ExchangeRate;
use App\Models\ExchangeRate as EloquentExchangeRate;

class ExchangeRateMapper
{
    public static function toDomain(EloquentExchangeRate $exchangeRate): ExchangeRate
    {
        return ExchangeRate::fromPrimitives(
            id: $exchangeRate->id,
            company_id: $exchangeRate->company_id,
            currency_id: $exchangeRate->currency_id,
            rate: (float) $exchangeRate->rate,
            date: $exchangeRate->date instanceof \DateTime ? $exchangeRate->date->format('Y-m-d') : $exchangeRate->date,
            created_at: $exchangeRate->created_at?->format('Y-m-d H:i:s'),
            updated_at: $exchangeRate->updated_at?->format('Y-m-d H:i:s')
        );
    }

    public static function toEloquent(ExchangeRate $exchangeRate): EloquentExchangeRate
    {
        $eloquentExchangeRate = new EloquentExchangeRate();
        if ($exchangeRate->getId()) {
            $eloquentExchangeRate->id = $exchangeRate->getId();
        }
        $eloquentExchangeRate->company_id = $exchangeRate->getCompanyId();
        $eloquentExchangeRate->currency_id = $exchangeRate->getCurrencyId();
        $eloquentExchangeRate->rate = $exchangeRate->getRate();
        $eloquentExchangeRate->date = $exchangeRate->getDate();

        return $eloquentExchangeRate;
    }
}
