<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Route;

use App\Domain\Entities\Route\Route as RouteEntity;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Route\RouteMapper;
use App\Models\Route as EloquentRoute;
use Illuminate\Support\Facades\DB;

class EloquentRouteRepository implements RouteRepositoryInterface
{
    /**
     * @var array<int, string>
     */
    private array $relations = ['company', 'employee', 'creator', 'updater', 'documents'];

    /**
     * Get all company routes.
     *
     * @return array<int, RouteEntity>
     */
    public function index(): array
    {
        $models = EloquentRoute::forActiveCompany()
            ->with($this->relations)
            ->get();

        return $models->map(fn (EloquentRoute $model) => RouteMapper::toDomain($model))->all();
    }

    /**
     * Show route details.
     */
    public function show(int $id): RouteEntity
    {
        $model = EloquentRoute::forActiveCompany()
            ->with($this->relations)
            ->findOrFail($id);

        return RouteMapper::toDomain($model);
    }

    /**
     * Store a new route.
     */
    public function store(RouteEntity $route): RouteEntity
    {
        return DB::transaction(function () use ($route) {
            $model = EloquentRoute::create(RouteMapper::toEloquent($route));

            return RouteMapper::toDomain($model->load($this->relations));
        });
    }

    /**
     * Update an existing route.
     */
    public function update(RouteEntity $route): RouteEntity
    {
        return DB::transaction(function () use ($route) {
            $model = EloquentRoute::forActiveCompany()->findOrFail($route->getId());
            $model->update(RouteMapper::toEloquent($route));

            return RouteMapper::toDomain($model->fresh()->load($this->relations));
        });
    }

    /**
     * Delete a route by ID.
     */
    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $model = EloquentRoute::forActiveCompany()->findOrFail($id);

            return (bool) $model->delete();
        });
    }
}
