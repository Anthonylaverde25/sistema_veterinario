<?php

namespace App\Application\FileType\UseCases;

use App\Domain\Entities\FileType\FileType;
use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;

class ShowFileTypeUseCase
{
    public function __construct(
        private readonly FileTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): ?FileType
    {
        return $this->repository->find($id);
    }
}
