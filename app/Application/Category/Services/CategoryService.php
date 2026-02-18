<?php

namespace App\Application\Category\Services;

use App\Application\Category\UseCases\CreateCategoryUseCase;
use App\Application\Category\UseCases\DeleteCategoryUseCase;
use App\Application\Category\UseCases\GetAllCategoriesUseCase;
use App\Application\Category\UseCases\GetCategoryByIdUseCase;
use App\Application\Category\UseCases\UpdateCategoryUseCase;
use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Domain\Entities\Category\Category;

class CategoryService
{
    public function __construct(
        private CreateCategoryUseCase $createUseCase,
        private UpdateCategoryUseCase $updateUseCase,
        private DeleteCategoryUseCase $deleteUseCase,
        private GetCategoryByIdUseCase $getByIdUseCase,
        private GetAllCategoriesUseCase $getAllUseCase,
    ) {
    }

    public function create(CreateCategoryData $data): Category
    {
        return $this->createUseCase->execute($data);
    }
    public function update(int $id, UpdateCategoryData $data): Category
    {
        return $this->updateUseCase->execute($id, $data);
    }
    public function delete(int $id): bool
    {
        return $this->deleteUseCase->execute($id);
    }
    public function show(int $id): ?Category
    {
        return $this->getByIdUseCase->execute($id);
    }
    public function index(): array
    {
        return $this->getAllUseCase->execute();
    }
}
