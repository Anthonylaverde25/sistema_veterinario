<?php
namespace App\Application\Category\UseCases;
use App\Domain\Entities\Category\DTOs\CreateCategoryData;
use App\Domain\Entities\Category\Category;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
class CreateCategoryUseCase
{
    public function __construct(private CategoryRepositoryInterface $repository)
    {
    }
    public function execute(CreateCategoryData $data): Category
    {
        $entity = Category::create($data);
        return $this->repository->create($entity);
    }
}
