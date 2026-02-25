<?php

namespace App\Application\FileType\UseCases;

use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;

class DeleteFileTypeUseCase
{
    public function __construct(
        private readonly FileTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
