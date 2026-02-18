<?php
namespace App\Domain\Interfaces\Category;
use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Domain\Entities\Category\Category;
interface CategoryRepositoryInterface
{
    public function create(CreateCategoryData $data): Category;
    public function update(int $id, UpdateCategoryData $data): Category;
    public function delete(int $id): bool;
    public function show(int $id): ?Category;
    public function index(): array;
}
