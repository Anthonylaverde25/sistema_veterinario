<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryCollection extends ResourceCollection
{
    public static $wrap = 'categories';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($category) {
            return [
                'id' => $category->getId(),
                'company_id' => $category->getCompanyId(),
                'parent_id' => $category->getParentId(),
                'name' => $category->getName(),
                'is_active' => $category->isActive(),
                'children' => collect($category->getChildren())->map(fn ($child) => [
                    'id' => $child->getId(),
                    'name' => $child->getName(),
                    'is_active' => $child->isActive(),
                ])->toArray(),
            ];
        })->toArray();
    }
}
