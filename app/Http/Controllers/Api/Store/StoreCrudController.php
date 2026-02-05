<?php

namespace App\Http\Controllers\Api\Store;

use App\Application\Stores\Services\StoreService;
use App\Domain\Entities\Stores\DTOs\{CreateStoreData, UpdateStoreData};
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreRequest;
use App\Http\Resources\Store\StoreCollection;
use App\Http\Resources\Store\StoreResource;
use App\Http\Resources\Store\StoreUpdatedResource;
use App\Http\Resources\Store\StoreCreatedResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use function PHPUnit\Framework\returnArgument;

class StoreCrudController extends Controller
{
    public function __construct(
        private StoreService $storeService
    ) {
    }

    public function index()
    {
        $stores = $this->storeService->index();
        return new StoreCollection($stores);
    }

    public function show(int $id)
    {
        $store = $this->storeService->show($id);
        return new StoreResource($store);

    }

    public function store(StoreRequest $request): JsonResponse
    {
        $data = CreateStoreData::fromArray($request->validatedWithCompany());
        $store = $this->storeService->create($data);
        return (new StoreCreatedResource($store))
            ->response()
            ->setStatusCode(201);
    }

    public function update(StoreRequest $request, int $id): JsonResponse
    {
        $data = UpdateStoreData::fromArray($request->validated());
        $store = $this->storeService->update($id, $data);

        return (new StoreUpdatedResource($store))->response();
    }

    public function destroy(int $id): JsonResponse
    {
        $this->storeService->delete($id);
        return response()->json(null, 204);
    }
}
