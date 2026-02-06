<?php

namespace App\Http\Controllers\Api\Family;

use App\Application\Family\Services\FamilyService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Family\FamilyActionResource;
use Illuminate\Http\JsonResponse;

class FamilyActionController extends Controller
{
    public function __construct(
        private FamilyService $familyService
    ) {
    }

    public function toggle(int $id): JsonResponse
    {
        $this->familyService->toggleStatus($id);

        return response()->json(new FamilyActionResource(null));
    }
}
