<?php

namespace App\Http\Controllers\Api\Category;

use App\Application\Category\Services\CategoryService;
use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\Category\CategoryCollection;
use App\Http\Resources\Category\CategoryResource;

class CategoryCrudController extends Controller
{
    public function __construct(private CategoryService $service) {}

    public function index()
    {
        return new CategoryCollection($this->service->index());
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = CreateCategoryData::fromArray($request->validated());
        $category = $this->service->create($data);

        return (new CategoryResource($category))->response()->setStatusCode(201);
    }

    public function show(int $id)
    {
        $category = $this->service->show($id);
        if (! $category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return new CategoryResource($category);
    }

    public function update(UpdateCategoryRequest $request, int $id)
    {
        $data = UpdateCategoryData::fromArray($request->validated());

        return new CategoryResource($this->service->update($id, $data));
    }

    public function destroy(int $id)
    {
        $this->service->delete($id);

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
