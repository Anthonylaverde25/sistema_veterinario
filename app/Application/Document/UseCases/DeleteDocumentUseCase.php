<?php

namespace App\Application\Document\UseCases;

use App\Domain\Interfaces\Document\DocumentRepositoryInterface;

class DeleteDocumentUseCase
{
    public function __construct(
        private readonly DocumentRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
