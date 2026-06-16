<?php

declare(strict_types=1);

namespace App\Application\Mobile\Routes\UseCases;

use App\Application\Route\UseCases\UpdateDeliveryStatusUseCase;
use App\Enums\RouteDeliveryStatus;

class UpdateMobileDeliveryStatusUseCase
{
    public function __construct(
        private readonly UpdateDeliveryStatusUseCase $updateDeliveryStatusUseCase,
        private readonly GetMobileRoutesUseCase $getMobileRoutesUseCase
    ) {}

    /**
     * Execute delivery status update for document in mobile route.
     *
     * @return array<int, array<string, mixed>>
     */
    public function execute(int $routeId, int $documentId, int $employeeId, string $status, ?string $notes): array
    {
        $statusEnum = RouteDeliveryStatus::from($status);
        $this->updateDeliveryStatusUseCase->execute($routeId, $documentId, $statusEnum, $notes, $employeeId);

        return $this->getMobileRoutesUseCase->execute($employeeId);
    }
}
