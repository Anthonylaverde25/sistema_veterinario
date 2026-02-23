<?php

namespace App\Http\Controllers;

use App\Application\Department\Services\DepartmentService;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use Illuminate\Http\JsonResponse;

class DepartmentCrudController extends Controller
{
    public function __construct(
        private readonly DepartmentService $service
    ) {
    }

    public function index(): JsonResponse
    {
        $departments = $this->service->index();
        return response()->json(DepartmentResource::collection($departments));
    }

    public function show(int $id): JsonResponse
    {
        $department = $this->service->show($id);
        return response()->json(new DepartmentResource($department));
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = $this->service->create($request->toDto());
        return response()->json(new DepartmentResource($department), 201);
    }

    public function update(UpdateDepartmentRequest $request, int $id): JsonResponse
    {
        $department = $this->service->update($id, $request->toDto());
        return response()->json(new DepartmentResource($department));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->destroy($id);
        return response()->json(null, 204);
    }
}
