<?php

namespace App\Http\Controllers\API\TaxRate;

use App\Http\Controllers\Controller;
use App\Application\TaxRate\Services\TaxRateService;
use Illuminate\Http\JsonResponse;

class TaxRateActionsController extends Controller
{
    public function __construct(
        private readonly TaxRateService $taxRateService
    ) {
    }

    public function destroy(int $id): JsonResponse
    {
        $this->taxRateService->delete($id);
        return response()->json(['message' => 'Tax rate deleted successfully'], 200);
    }
}
