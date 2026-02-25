<?php

namespace App\Application\File\UseCases;

use App\Domain\Interfaces\File\FileRepositoryInterface;

class IndexFilesUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository
    ) {
    }

    /**
     * @param string $fileableType
     * @param int $fileableId
     * @return \App\Domain\Entities\File\File[]
     */
    public function execute(string $fileableType, int $fileableId): array
    {
        return $this->repository->getByFileable($fileableType, $fileableId);
    }
}
