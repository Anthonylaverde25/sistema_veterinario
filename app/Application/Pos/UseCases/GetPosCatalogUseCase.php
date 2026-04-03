<?php

namespace App\Application\Pos\UseCases;

use App\Domain\Interfaces\Item\ItemRepositoryInterface;

class GetPosCatalogUseCase
{
    public function __construct(
        private readonly ItemRepositoryInterface $itemRepository
    ) {}

    public function execute(int $companyId): array
    {
        return $this->itemRepository->getPosCatalog($companyId);
    }
}
