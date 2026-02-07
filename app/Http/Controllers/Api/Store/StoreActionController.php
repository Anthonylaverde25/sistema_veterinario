<?php

namespace App\Http\Controllers\Api\Store;

use App\Application\Stores\Services\StoreService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Store\StoreActionResource;
use Illuminate\Http\JsonResponse;

class StoreActionController extends Controller
{
    public function __construct(
        private StoreService $storeService
    ) {
    }

    public function toggle(int $id): JsonResponse
    {
        $this->storeService->toggleStatus($id);

        return response()->json(new StoreActionResource(null));
    }

    public function removeAddress(int $storeId, int $addressId): JsonResponse
    {
        $this->storeService->removeAddress($storeId, $addressId);

        return response()->json(null, 204);
    }
}
