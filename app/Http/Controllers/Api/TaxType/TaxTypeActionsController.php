<?php

namespace App\Http\Controllers\API\TaxType;

use App\Http\Controllers\Controller;
use App\Application\TaxType\Services\TaxTypeService;
use Illuminate\Http\JsonResponse;

class TaxTypeActionsController extends Controller
{
    public function __construct(
        private readonly TaxTypeService $taxTypeService
    ) {
    }

    public function destroy(int $id): JsonResponse
    {
        $this->taxTypeService->delete($id);
        return response()->json(['message' => 'Tax type deleted successfully'], 200);
    }
}
