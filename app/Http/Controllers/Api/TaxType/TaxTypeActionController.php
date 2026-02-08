<?php

namespace App\Http\Controllers\Api\TaxType;

use App\Application\TaxType\Services\TaxTypeService;
use App\Http\Controllers\Controller;
use App\Http\Resources\TaxType\TaxTypeActionResource;
use Illuminate\Http\JsonResponse;

class TaxTypeActionController extends Controller
{
    public function __construct(
        private readonly TaxTypeService $taxTypeService
    ) {
    }

    public function toggle(int $id): JsonResponse
    {
        $this->taxTypeService->toggleStatus($id);

        return response()->json(new TaxTypeActionResource(null));
    }
}
