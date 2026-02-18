<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Category;

use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Domain\Entities\Category\Category;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\CategoryMapper;
use App\Models\Category as EloquentCategory;

class EloquentCategoryRepositoryCrud implements CategoryRepositoryInterface
{
    public function index(): array
    {
        $categories = EloquentCategory::forActiveCompany()->with(['parent', 'children'])->whereNull('parent_id')->get();
        return $categories->map(fn(EloquentCategory $m) => CategoryMapper::toDomain($m))->toArray();
    }

    public function show(int $id): ?Category
    {
        $model = EloquentCategory::with(['parent', 'children'])->find($id);
        return $model ? CategoryMapper::toDomain($model) : null;
    }

    public function create(CreateCategoryData $data): Category
    {
        $entity = Category::create($data);
        $model = EloquentCategory::create($entity->toPrimitives());
        return CategoryMapper::toDomain($model->load(['parent', 'children']));
    }

    public function update(int $id, UpdateCategoryData $data): Category
    {
        $model = EloquentCategory::findOrFail($id);
        $entity = CategoryMapper::toDomain($model);
        $updated = $entity->updateFrom($data);
        $model->update($updated->toPrimitives());
        return CategoryMapper::toDomain($model->fresh()->load(['parent', 'children']));
    }

    public function delete(int $id): bool
    {
        return EloquentCategory::findOrFail($id)->delete();
    }
}
