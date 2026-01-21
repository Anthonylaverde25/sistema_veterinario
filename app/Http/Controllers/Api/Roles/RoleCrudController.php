<?php

namespace App\Http\Controllers\Api\Roles;

use App\Application\Roles\UseCases\service\RoleService;
use App\Domain\Entities\Roles\DTOs\CreateRoleData;
use App\Domain\Entities\Roles\DTOs\UpdateRoleData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Roles\StoreRoleRequest;
use App\Http\Requests\Roles\UpdateRoleRequest;
use App\Http\Resources\Roles\RoleResource;
use App\Http\Resources\Roles\RoleCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RoleCrudController extends Controller
{
    public function __construct(
        private readonly RoleService $service
    ) {
    }

    public function index(Request $request): RoleCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $roles = $this->service->index($perPage);

        return new RoleCollection($roles);
    }

    public function store(StoreRoleRequest $request): JsonResponse
    {
        $data = CreateRoleData::fromArray($request->validated());
        $role = $this->service->create($data);

        return (new RoleResource($role))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): RoleResource
    {
        $role = $this->service->show($id);

        return new RoleResource($role);
    }

    public function update(UpdateRoleRequest $request, int $id): RoleResource
    {
        $data = UpdateRoleData::fromArray($request->validated());
        $role = $this->service->update($id, $data);
        return new RoleResource($role);
    }

    // public function update(UpdateRoleRequest $request, int $id): RoleResource
    // {
    //     $role = $this->service->update($id, $request->validated());

    //     return new RoleResource($role);
    // }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json([
            'message' => 'Role deleted successfully'
        ], 200);
    }
}
