<?php
namespace App\Application\Category\UseCases;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
class DeleteCategoryUseCase
{
    public function __construct(private CategoryRepositoryInterface $repository)
    {
    }
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
