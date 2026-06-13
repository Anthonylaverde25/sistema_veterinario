<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Route;

use App\Application\Route\Services\RouteService;
use App\Domain\Entities\Route\DTOs\CreateRouteData;
use App\Domain\Entities\Route\DTOs\UpdateRouteData;
use App\Enums\RouteDeliveryStatus;
use App\Enums\RouteStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RouteController extends Controller
{
    public function __construct(
        private readonly RouteService $service
    ) {}

    public function index(): JsonResponse
    {
        $data = $this->service->index();

        return response()->json(['data' => $data]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'required|integer|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
            'document_ids' => 'required|array|min:1',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);

        $validated['company_id'] = Auth::user()->active_company_id;
        $validated['created_by'] = Auth::id();

        $dto = CreateRouteData::fromArray($validated);
        $route = $this->service->create($dto);

        return response()->json(['data' => $route->toPrimitives()], 201);
    }

    public function show(int $id): JsonResponse
    {
        $data = $this->service->show($id);

        return response()->json(['data' => $data]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'nullable|integer|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['updated_by'] = Auth::id();

        $dto = UpdateRouteData::fromArray($validated);
        $route = $this->service->update($id, $dto);

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Route deleted successfully.']);
    }

    public function assignDocuments(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'document_ids' => 'required|array|min:1',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);

        $route = $this->service->assignDocuments($id, $validated['document_ids']);

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:draft,scheduled,in_progress,completed,cancelled',
        ]);

        $statusEnum = RouteStatus::from($validated['status']);
        $route = $this->service->updateStatus($id, $statusEnum, (int) Auth::id());

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function updateDeliveryStatus(Request $request, int $id, int $documentId): JsonResponse
    {
        $validated = $request->validate([
            'delivery_status' => 'required|string|in:pending,delivered,failed,rescheduled',
            'delivery_notes' => 'nullable|string|max:1000',
        ]);

        $statusEnum = RouteDeliveryStatus::from($validated['delivery_status']);
        $route = $this->service->updateDeliveryStatus(
            $id,
            $documentId,
            $statusEnum,
            $validated['delivery_notes'] ?? null,
            (int) Auth::id()
        );

        return response()->json(['data' => $route->toPrimitives()]);
    }
}
