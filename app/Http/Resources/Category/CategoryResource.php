<?php

namespace App\Http\Resources\Category;

use App\Domain\Entities\Category\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public static $wrap = 'category';

    public function toArray(Request $request): array
    {
        /** @var Category $category */
        $category = $this->resource;

        return [
            'id' => $category->getId(),
            'company_id' => $category->getCompanyId(),
            'parent_id' => $category->getParentId(),
            'parent_name' => $category->getParentName(),
            'name' => $category->getName(),
            'description' => $category->getDescription(),
            'is_active' => $category->isActive(),
            'children' => collect($category->getChildren())->map(fn ($child) => [
                'id' => $child->getId(),
                'name' => $child->getName(),
                'is_active' => $child->isActive(),
            ])->toArray(),
        ];
    }
}
