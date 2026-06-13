<?php

declare(strict_types=1);

namespace App\Application\Route\UseCases;

use App\Application\Document\UseCases\UpdateDocumentUseCase;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Entities\Route\Route;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Enums\RouteDeliveryStatus;
use App\Models\Route as EloquentRoute;
use Illuminate\Support\Facades\DB;

class UpdateDeliveryStatusUseCase
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository,
        private readonly UpdateDocumentUseCase $updateDocumentUseCase
    ) {}

    public function execute(int $routeId, int $documentId, RouteDeliveryStatus $status, ?string $notes, int $userId): Route
    {
        return DB::transaction(function () use ($routeId, $documentId, $status, $notes, $userId) {
            $route = EloquentRoute::forActiveCompany()->findOrFail($routeId);

            $pivotData = [
                'delivery_status' => $status->value,
                'delivery_notes' => $notes,
                'delivered_at' => $status === RouteDeliveryStatus::DELIVERED ? now() : null,
            ];

            $route->documents()->updateExistingPivot($documentId, $pivotData);

            // Update the status of the Document itself based on delivery outcome
            if ($status === RouteDeliveryStatus::DELIVERED) {
                // Mark document as delivered
                $updateData = new UpdateDocumentData(
                    status_key: 'delivered',
                    updated_by: $userId
                );
                $this->updateDocumentUseCase->execute($documentId, $updateData);
            } elseif ($status === RouteDeliveryStatus::FAILED || $status === RouteDeliveryStatus::RESCHEDULED) {
                // If delivery failed or was rescheduled, return Document status to 'validated'
                // so it becomes available for other routes.
                $updateData = new UpdateDocumentData(
                    status_key: 'validated',
                    updated_by: $userId
                );
            }

            // Check if all documents in the route are now delivered
            $allDelivered = ! $route->documents()
                ->wherePivot('delivery_status', '!=', RouteDeliveryStatus::DELIVERED->value)
                ->exists();

            if ($allDelivered) {
                // Change route status to COMPLETED automatically
                $route->update([
                    'status' => \App\Enums\RouteStatus::COMPLETED->value,
                    'updated_by' => $userId,
                ]);
            }

            return $this->repository->show($routeId);
        });
    }
}
