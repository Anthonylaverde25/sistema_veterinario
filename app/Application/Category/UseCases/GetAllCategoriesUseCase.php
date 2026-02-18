<?php
namespace App\Application\Category\UseCases;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
class GetAllCategoriesUseCase
{
    public function __construct(private CategoryRepositoryInterface $repository)
    {
    }
    public function execute(): array
    {
        return $this->repository->index();
    }
}
