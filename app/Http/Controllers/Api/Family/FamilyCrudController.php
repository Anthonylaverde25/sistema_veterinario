<?php

namespace App\Http\Controllers\Api\Family;

use App\Application\Family\Services\FamilyService;
use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Family\StoreFamilyRequest;
use App\Http\Requests\Family\UpdateFamilyRequest;
use App\Http\Resources\Family\FamilyCollection;
use App\Http\Resources\Family\FamilyCreatedResource;
use App\Http\Resources\Family\FamilyResource;
use App\Http\Resources\Family\FamilyUpdatedResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class FamilyCrudController extends Controller
{
    public function __construct(
        private FamilyService $service
    ) {
    }

    public function index()
    {
        $families = $this->service->index();
        return new FamilyCollection($families);
    }

    public function store(StoreFamilyRequest $request)
    {
        $data = CreateFamilyData::fromArray($request->validated());
        $family = $this->service->create($data);
        return (new FamilyCreatedResource($family))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id)
    {
        $family = $this->service->show($id);
        if (!$family) {
            return response()->json(['message' => 'Family not found'], 404);
        }
        return new FamilyResource($family);
    }

    public function update(UpdateFamilyRequest $request, int $id)
    {
        $data = UpdateFamilyData::fromArray($request->validated());
        $family = $this->service->update($id, $data);
        return new FamilyUpdatedResource($family);
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Family deleted successfully']);
    }
}
