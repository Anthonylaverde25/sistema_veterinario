<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Route;

use App\Domain\Entities\Route\Route as RouteEntity;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Models\Route as EloquentRoute;
use Illuminate\Support\Facades\DB;

class EloquentRouteRepository implements RouteRepositoryInterface
{
    private array $relations = ['company', 'employee', 'creator', 'updater', 'documents'];

    public function index(): array
    {
        $models = EloquentRoute::forActiveCompany()
            ->with($this->relations)
            ->get();

        return $models->map(fn ($model) => RouteEntity::fromPrimitives($model))->all();
    }

    public function show(int $id): RouteEntity
    {
        $model = EloquentRoute::forActiveCompany()
            ->with($this->relations)
            ->findOrFail($id);

        return RouteEntity::fromPrimitives($model);
    }

    public function store(array $data): RouteEntity
    {
        return DB::transaction(function () use ($data) {
            $model = EloquentRoute::create($data);
            return RouteEntity::fromPrimitives($model->load($this->relations));
        });
    }

    public function update(int $id, array $data): RouteEntity
    {
        return DB::transaction(function () use ($id, $data) {
            $model = EloquentRoute::forActiveCompany()->findOrFail($id);
            $model->update($data);
            return RouteEntity::fromPrimitives($model->fresh()->load($this->relations));
        });
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $model = EloquentRoute::forActiveCompany()->findOrFail($id);
            return (bool) $model->delete();
        });
    }
}
