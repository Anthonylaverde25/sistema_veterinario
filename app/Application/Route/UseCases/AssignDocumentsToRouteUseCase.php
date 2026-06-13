<?php

declare(strict_types=1);

namespace App\Application\Route\UseCases;

use App\Domain\Entities\Route\Route;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Enums\RouteStatus;
use App\Models\Document;
use App\Models\Route as EloquentRoute;
use Illuminate\Validation\ValidationException;

class AssignDocumentsToRouteUseCase
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository
    ) {}

    /**
     * Assigns multiple documents (delivery notes) to a route.
     *
     * @param int $routeId
     * @param array $documentIds Array of document IDs in order
     * @return Route
     * @throws ValidationException
     */
    public function execute(int $routeId, array $documentIds): Route
    {
        $route = EloquentRoute::forActiveCompany()->findOrFail($routeId);

        // Fetch documents and load documentType and status relationships
        $documents = Document::forActiveCompany()
            ->with(['documentType', 'status'])
            ->whereIn('id', $documentIds)
            ->get();

        foreach ($documents as $document) {
            // 1. Validate document type code is DLV and operation is sale
            if ($document->documentType->code !== 'DLV' || $document->operation !== 'sale') {
                throw ValidationException::withMessages([
                    'document_ids' => ["Document #{$document->number_serie} must be a sales delivery note (DLV)."],
                ]);
            }

            // 2. Validate document status is 'validated'
            if ($document->status->key !== 'validated') {
                throw ValidationException::withMessages([
                    'document_ids' => ["Document #{$document->number_serie} must be in 'validated' status to be routed."],
                ]);
            }

            // 3. Concurrency check: Ensure document is not in another active (in_progress) or planned (scheduled) route
            $activeRouteCount = $document->routes()
                ->where('routes.id', '!=', $routeId)
                ->whereIn('routes.status', [RouteStatus::SCHEDULED->value, RouteStatus::IN_PROGRESS->value])
                ->count();

            if ($activeRouteCount > 0) {
                throw ValidationException::withMessages([
                    'document_ids' => ["Document #{$document->number_serie} is already assigned to another active or scheduled route."],
                ]);
            }
        }

        // Prepare pivot data with sort_order
        $syncData = [];
        foreach ($documentIds as $index => $id) {
            $syncData[$id] = [
                'sort_order' => $index,
                'delivery_status' => \App\Enums\RouteDeliveryStatus::PENDING->value,
            ];
        }

        // Sync documents in database pivot
        $route->documents()->sync($syncData);

        return $this->repository->show($routeId);
    }
}
