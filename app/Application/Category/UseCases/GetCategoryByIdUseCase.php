<?php
namespace App\Application\Category\UseCases;
use App\Domain\Entities\Category\Category;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
class GetCategoryByIdUseCase
{
    public function __construct(private CategoryRepositoryInterface $repository)
    {
    }
    public function execute(int $id): ?Category
    {
        return $this->repository->show($id);
    }
}
