<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Category\Category;
use App\Models\Category as EloquentCategory;

class CategoryMapper
{
    public static function toDomain(EloquentCategory $model): Category
    {
        return Category::fromPrimitives($model);
    }
}
