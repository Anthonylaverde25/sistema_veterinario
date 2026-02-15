<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\CurrencyService;
use Illuminate\Http\JsonResponse;

class CurrencyController extends Controller
{
    public function __construct(
        private readonly CurrencyService $currencyService
    ) {
    }

    public function index(): JsonResponse
    {
        $currencies = $this->currencyService->index();

        return response()->json([
            'data' => $currencies->map(fn($currency) => $currency->toPrimitives())
        ]);
    }
}
