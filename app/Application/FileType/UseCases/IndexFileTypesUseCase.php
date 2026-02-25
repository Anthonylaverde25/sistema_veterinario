<?php

namespace App\Application\FileType\UseCases;

use App\Domain\Entities\FileType\FileType;
use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;

class IndexFileTypesUseCase
{
    public function __construct(
        private readonly FileTypeRepositoryInterface $repository
    ) {
    }

    /**
     * @return FileType[]
     */
    public function execute(): array
    {
        return $this->repository->all();
    }
}
