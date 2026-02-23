<?php
namespace App\Application\Category\UseCases;
use App\Domain\Entities\Category\DTOs\UpdateCategoryData;
use App\Domain\Entities\Category\Category;
use App\Domain\Interfaces\Category\CategoryRepositoryInterface;
class UpdateCategoryUseCase
{
    public function __construct(private CategoryRepositoryInterface $repository)
    {
    }
    public function execute(int $id, UpdateCategoryData $data): Category
    {
        $entity = $this->repository->show($id);

        if (!$entity) {
            throw new \Exception("Category not found");
        }

        $updatedEntity = $entity->updateFrom($data);
        return $this->repository->update($updatedEntity);
    }
}
