<?php

namespace App\Application\File\UseCases;

use App\Application\File\Support\FileableTypeResolver;
use App\Domain\Interfaces\File\FileRepositoryInterface;

class IndexFilesUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository,
        private readonly FileableTypeResolver $fileableTypeResolver
    ) {
    }

    /**
     * @param string $fileableType
     * @param int $fileableId
     * @return \App\Domain\Entities\File\File[]
     */
    public function execute(string $fileableType, int $fileableId): array
    {
        $fileableModelClass = $this->fileableTypeResolver->resolve($fileableType);

        return $this->repository->getByFileable($fileableModelClass, $fileableId);
    }
}
