<?php

namespace App\Http\Resources\Currency;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CurrencyCollection extends ResourceCollection
{
    public static $wrap = 'currencies';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($currency) {
            return [
                'id' => $currency->getId(),
                'code' => $currency->getCode(),
                'name' => $currency->getName(),
                'symbol' => $currency->getSymbol(),
                'precision' => $currency->getPrecision(),
                'active' => $currency->isActive(),
                'created_at' => $currency->getCreatedAt(),
                'updated_at' => $currency->getUpdatedAt(),
            ];
        })->toArray();
    }
}
