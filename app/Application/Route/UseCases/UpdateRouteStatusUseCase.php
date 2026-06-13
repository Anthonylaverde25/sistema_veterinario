<?php

declare(strict_types=1);

namespace App\Application\Route\UseCases;

use App\Application\Document\UseCases\UpdateDocumentUseCase;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Entities\Route\Route;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Enums\RouteDeliveryStatus;
use App\Enums\RouteStatus;
use App\Models\Route as EloquentRoute;
use Illuminate\Support\Facades\DB;

class UpdateRouteStatusUseCase
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository,
        private readonly UpdateDocumentUseCase $updateDocumentUseCase
    ) {}

    public function execute(int $routeId, RouteStatus $status, int $userId): Route
    {
        return DB::transaction(function () use ($routeId, $status, $userId) {
            $route = EloquentRoute::forActiveCompany()->findOrFail($routeId);

            // Update route status
            $route->update([
                'status' => $status->value,
                'updated_by' => $userId,
            ]);

            // If the route goes IN_PROGRESS, mark all pending documents as 'shipped' (in transit)
            if ($status === RouteStatus::IN_PROGRESS) {
                foreach ($route->documents as $document) {
                    $pivotStatus = $document->pivot->delivery_status;
                    if ($pivotStatus === RouteDeliveryStatus::PENDING->value) {
                        $updateData = new UpdateDocumentData(
                            status_key: 'shipped',
                            updated_by: $userId
                        );
                        $this->updateDocumentUseCase->execute($document->id, $updateData);
                    }
                }
            }

            // If the route is CANCELLED, reset all pending/failed/rescheduled documents to 'validated'
            if ($status === RouteStatus::CANCELLED) {
                foreach ($route->documents as $document) {
                    $pivotStatus = $document->pivot->delivery_status;
                    if (in_array($pivotStatus, [RouteDeliveryStatus::PENDING->value, RouteDeliveryStatus::FAILED->value, RouteDeliveryStatus::RESCHEDULED->value], true)) {
                        $updateData = new UpdateDocumentData(
                            status_key: 'validated',
                            updated_by: $userId
                        );
                        $this->updateDocumentUseCase->execute($document->id, $updateData);
                    }
                }
            }

            return $this->repository->show($routeId);
        });
    }
}
