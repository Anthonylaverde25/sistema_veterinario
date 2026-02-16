<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Currency\Currency;
use App\Models\Currency as EloquentCurrency;

class CurrencyMapper
{
    public static function toDomain(EloquentCurrency $currency): Currency
    {
        return Currency::fromPrimitives(
            id: $currency->id,
            code: $currency->code,
            name: $currency->name,
            symbol: $currency->symbol,
            precision: $currency->precision,
            active: $currency->active,
            created_at: $currency->created_at?->format('Y-m-d H:i:s'),
            updated_at: $currency->updated_at?->format('Y-m-d H:i:s')
        );
    }

    public static function toEloquent(Currency $currency): EloquentCurrency
    {
        $eloquentCurrency = new EloquentCurrency();
        if ($currency->getId()) {
            $eloquentCurrency->id = $currency->getId();
        }
        $eloquentCurrency->code = $currency->getCode();
        $eloquentCurrency->name = $currency->getName();
        $eloquentCurrency->symbol = $currency->getSymbol();
        $eloquentCurrency->precision = $currency->getPrecision();
        $eloquentCurrency->active = $currency->isActive();

        return $eloquentCurrency;
    }
}
