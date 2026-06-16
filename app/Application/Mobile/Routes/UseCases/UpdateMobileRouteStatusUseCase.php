<?php

declare(strict_types=1);

namespace App\Application\Mobile\Routes\UseCases;

use App\Application\Route\UseCases\UpdateRouteStatusUseCase;
use App\Enums\RouteStatus;

class UpdateMobileRouteStatusUseCase
{
    public function __construct(
        private readonly UpdateRouteStatusUseCase $updateRouteStatusUseCase,
        private readonly GetMobileRoutesUseCase $getMobileRoutesUseCase
    ) {}

    /**
     * Execute status update for mobile route.
     *
     * @return array<int, array<string, mixed>>
     */
    public function execute(int $routeId, int $employeeId, string $status): array
    {
        $statusEnum = RouteStatus::from($status);
        $this->updateRouteStatusUseCase->execute($routeId, $statusEnum, $employeeId);

        return $this->getMobileRoutesUseCase->execute($employeeId);
    }
}
