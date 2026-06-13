<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Route;

use App\Application\Route\UseCases\AssignDocumentsToRouteUseCase;
use App\Application\Route\UseCases\CreateRouteUseCase;
use App\Application\Route\UseCases\UpdateDeliveryStatusUseCase;
use App\Application\Route\UseCases\UpdateRouteStatusUseCase;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Enums\RouteDeliveryStatus;
use App\Enums\RouteStatus;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RouteController extends Controller
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository,
        private readonly CreateRouteUseCase $createUseCase,
        private readonly AssignDocumentsToRouteUseCase $assignDocumentsUseCase,
        private readonly UpdateRouteStatusUseCase $updateRouteStatusUseCase,
        private readonly UpdateDeliveryStatusUseCase $updateDeliveryStatusUseCase
    ) {}

    public function index(): JsonResponse
    {
        $routes = \App\Models\Route::forActiveCompany()
            ->with(['employee'])
            ->get();

        $data = $routes->map(function ($route) {
            return [
                'id' => $route->id,
                'company_id' => $route->company_id,
                'code' => $route->code,
                'status' => $route->status->value,
                'employee_id' => $route->employee_id,
                'notes' => $route->notes,
                'created_by' => $route->created_by,
                'updated_by' => $route->updated_by,
                'created_at' => $route->created_at ? $route->created_at->toIso8601String() : null,
                'updated_at' => $route->updated_at ? $route->updated_at->toIso8601String() : null,
                'employee' => $route->employee ? [
                    'id' => $route->employee->id,
                    'full_name' => $route->employee->first_name . ' ' . $route->employee->last_name,
                ] : null,
            ];
        });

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

        $route = $this->createUseCase->execute($validated);

        return response()->json(['data' => $route->toPrimitives()], 201);
    }

    public function show(int $id): JsonResponse
    {
        $route = $this->repository->show($id);

        // Fetch documents details along with their pivot attributes
        $eloquentRoute = \App\Models\Route::forActiveCompany()
            ->with(['documents.documentType', 'documents.status'])
            ->findOrFail($id);

        $documents = $eloquentRoute->documents->map(function ($doc) {
            return [
                'id' => $doc->id,
                'number_serie' => $doc->number_serie ?? $doc->external_reference ?? '(Borrador)',
                'partner_name' => $doc->partner_snapshot['name'] ?? ($doc->partner ? $doc->partner->name : 'N/A'),
                'total' => (float) $doc->total,
                'status' => $doc->status ? [
                    'key' => $doc->status->key,
                    'name' => $doc->status->name,
                    'color' => $doc->status->color,
                ] : null,
                'sort_order' => $doc->pivot->sort_order,
                'delivery_status' => $doc->pivot->delivery_status,
                'delivery_notes' => $doc->pivot->delivery_notes,
                'delivered_at' => $doc->pivot->delivered_at,
            ];
        });

        $data = $route->toPrimitives();
        $data['documents'] = $documents;

        return response()->json(['data' => $data]);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'employee_id' => 'nullable|integer|exists:employees,id',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['updated_by'] = Auth::id();

        $route = $this->repository->update($id, $validated);

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return response()->json(['message' => 'Route deleted successfully.']);
    }

    public function assignDocuments(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'document_ids' => 'required|array|min:1',
            'document_ids.*' => 'required|integer|exists:documents,id',
        ]);

        $route = $this->assignDocumentsUseCase->execute($id, $validated['document_ids']);

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:draft,scheduled,in_progress,completed,cancelled',
        ]);

        $statusEnum = RouteStatus::from($validated['status']);
        $route = $this->updateRouteStatusUseCase->execute($id, $statusEnum, (int) Auth::id());

        return response()->json(['data' => $route->toPrimitives()]);
    }

    public function updateDeliveryStatus(Request $request, int $id, int $documentId): JsonResponse
    {
        $validated = $request->validate([
            'delivery_status' => 'required|string|in:pending,delivered,failed,rescheduled',
            'delivery_notes' => 'nullable|string|max:1000',
        ]);

        $statusEnum = RouteDeliveryStatus::from($validated['delivery_status']);
        $route = $this->updateDeliveryStatusUseCase->execute(
            $id,
            $documentId,
            $statusEnum,
            $validated['delivery_notes'] ?? null,
            (int) Auth::id()
        );

        return response()->json(['data' => $route->toPrimitives()]);
    }
}
