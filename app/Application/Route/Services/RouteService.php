<?php

declare(strict_types=1);

namespace App\Application\Route\Services;

use App\Application\Route\UseCases\AssignDocumentsToRouteUseCase;
use App\Application\Route\UseCases\CreateRouteUseCase;
use App\Application\Route\UseCases\UpdateDeliveryStatusUseCase;
use App\Application\Route\UseCases\UpdateRouteStatusUseCase;
use App\Domain\Entities\Route\DTOs\CreateRouteData;
use App\Domain\Entities\Route\DTOs\UpdateRouteData;
use App\Domain\Entities\Route\Route;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Enums\RouteDeliveryStatus;
use App\Enums\RouteStatus;
use App\Models\Route as EloquentRoute;

final class RouteService
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository,
        private readonly CreateRouteUseCase $createUseCase,
        private readonly AssignDocumentsToRouteUseCase $assignDocumentsUseCase,
        private readonly UpdateRouteStatusUseCase $updateRouteStatusUseCase,
        private readonly UpdateDeliveryStatusUseCase $updateDeliveryStatusUseCase
    ) {}

    /**
     * Get all active company routes with their assigned employee.
     *
     * @return array<int, array<string, mixed>>
     */
    public function index(): array
    {
        $routes = EloquentRoute::forActiveCompany()
            ->with(['employee'])
            ->get();

        return $routes->map(function (EloquentRoute $route): array {
            /** @var \App\Models\Employee|null $employee */
            $employee = $route->employee;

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
                'employee' => $employee ? [
                    'id' => $employee->id,
                    'full_name' => $employee->first_name.' '.$employee->last_name,
                ] : null,
            ];
        })->all();
    }

    /**
     * Create a new route.
     */
    public function create(CreateRouteData $data): Route
    {
        return $this->createUseCase->execute($data);
    }

    /**
     * Show details of a specific route with its assigned documents.
     *
     * @return array<string, mixed>
     */
    public function show(int $id): array
    {
        $route = $this->repository->show($id);

        // Fetch documents details along with their pivot attributes
        $eloquentRoute = EloquentRoute::forActiveCompany()
            ->with(['documents.documentType', 'documents.status'])
            ->findOrFail($id);

        $documents = $eloquentRoute->documents->map(function (\Illuminate\Database\Eloquent\Model $model): array {
            /** @var \App\Models\Document $doc */
            $doc = $model;

            /** @var object{sort_order: int, delivery_status: string, delivery_notes: string|null, delivered_at: string|null}|null $pivot */
            $pivot = $doc->getAttribute('pivot');

            /** @var \App\Models\DocumentStatus|null $status */
            $status = $doc->status;

            /** @var \App\Models\Partner|null $partner */
            $partner = $doc->partner;

            return [
                'id' => $doc->id,
                'number_serie' => $doc->number_serie ?? $doc->external_reference ?? '(Borrador)',
                'partner_name' => $doc->partner_snapshot['name'] ?? ($partner ? $partner->name : 'N/A'),
                'total' => (float) $doc->total,
                'status' => $status ? [
                    'key' => $status->key,
                    'name' => $status->name,
                    'color' => $status->color,
                ] : null,
                'sort_order' => $pivot ? $pivot->sort_order : null,
                'delivery_status' => $pivot ? $pivot->delivery_status : null,
                'delivery_notes' => $pivot ? $pivot->delivery_notes : null,
                'delivered_at' => $pivot ? $pivot->delivered_at : null,
            ];
        });

        $data = $route->toPrimitives();
        $data['documents'] = $documents;

        return $data;
    }

    /**
     * Update route details.
     */
    public function update(int $id, UpdateRouteData $data): Route
    {
        $existingRoute = $this->repository->show($id);
        $updatedRoute = $existingRoute->updateFromData($data);

        return $this->repository->update($updatedRoute);
    }

    /**
     * Delete a route by ID.
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Assign documents to a route.
     *
     * @param  array<int, int>  $documentIds
     */
    public function assignDocuments(int $id, array $documentIds): Route
    {
        return $this->assignDocumentsUseCase->execute($id, $documentIds);
    }

    /**
     * Update the overall route status.
     */
    public function updateStatus(int $id, RouteStatus $status, int $userId): Route
    {
        return $this->updateRouteStatusUseCase->execute($id, $status, $userId);
    }

    /**
     * Update the delivery status of a specific document in a route.
     */
    public function updateDeliveryStatus(
        int $id,
        int $documentId,
        RouteDeliveryStatus $status,
        ?string $notes,
        int $userId
    ): Route {
        return $this->updateDeliveryStatusUseCase->execute($id, $documentId, $status, $notes, $userId);
    }
}
