<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExchangeRateService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ExchangeRateController extends Controller
{
    public function __construct(
        private readonly ExchangeRateService $exchangeRateService
    ) {
    }

    public function index(): JsonResponse
    {
        // Typically, we want to show exchange rates for the user's active company.
        $user = Auth::user();
        if ($user && $user->active_company_id) {
            $exchangeRates = $this->exchangeRateService->getByCompany($user->active_company_id);
        } else {
            $exchangeRates = $this->exchangeRateService->index();
        }

        return response()->json([
            'data' => $exchangeRates->map(fn($rate) => $rate->toPrimitives())
        ]);
    }
}
