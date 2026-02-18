<?php
namespace App\Application\Item\UseCases;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
class DeleteItemUseCase
{
    public function __construct(private ItemRepositoryInterface $repository)
    {
    }
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
