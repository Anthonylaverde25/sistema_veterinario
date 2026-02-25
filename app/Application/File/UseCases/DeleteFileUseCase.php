<?php

namespace App\Application\File\UseCases;

use App\Domain\Interfaces\File\FileRepositoryInterface;

class DeleteFileUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        // Physical file deletion is optional and managed at infrastructure, but the user requirement was DB soft delete.
        return $this->repository->delete($id);
    }
}
