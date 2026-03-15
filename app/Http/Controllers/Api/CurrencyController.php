<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Currency\CurrencyCollection;
use App\Services\CurrencyService;

class CurrencyController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService
    ) {}

    public function index(): CurrencyCollection
    {
        $currencies = $this->currencyService->index();

        return new CurrencyCollection($currencies);
    }
}
