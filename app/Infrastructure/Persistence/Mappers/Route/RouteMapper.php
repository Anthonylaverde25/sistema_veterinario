<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\Route;

use App\Domain\Entities\Route\Route;
use App\Models\Route as EloquentRoute;

class RouteMapper
{
    /**
     * Map Eloquent model to Domain Entity.
     */
    public static function toDomain(EloquentRoute $eloquentRoute): Route
    {
        return Route::fromPrimitives($eloquentRoute);
    }

    /**
     * Map Domain Entity to Eloquent attributes array.
     *
     * @return array<string, mixed>
     */
    public static function toEloquent(Route $route): array
    {
        return [
            'company_id' => $route->getCompanyId(),
            'code' => $route->getCode(),
            'status' => $route->getStatus()->value,
            'employee_id' => $route->getEmployeeId(),
            'notes' => $route->getNotes(),
            'created_by' => $route->getCreatedBy(),
            'updated_by' => $route->getUpdatedBy(),
        ];
    }
}
