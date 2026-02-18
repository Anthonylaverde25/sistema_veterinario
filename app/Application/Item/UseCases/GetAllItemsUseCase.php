<?php
namespace App\Application\Item\UseCases;
use App\Domain\Interfaces\Item\ItemRepositoryInterface;
class GetAllItemsUseCase
{
    public function __construct(private ItemRepositoryInterface $repository)
    {
    }
    public function execute(): array
    {
        return $this->repository->index();
    }
}
