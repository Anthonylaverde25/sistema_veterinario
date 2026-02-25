<?php

namespace App\Application\File\UseCases;

use App\Domain\Entities\File\File;
use App\Domain\Interfaces\File\FileRepositoryInterface;

class DownloadFileUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): ?File
    {
        return $this->repository->find($id);
    }
}
