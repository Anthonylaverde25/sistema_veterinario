<?php

namespace App\Domain\Interfaces\File;

use App\Domain\Entities\File\File;

interface FileRepositoryInterface
{
    /**
     * @param string $fileableType
     * @param int $fileableId
     * @return File[]
     */
    public function getByFileable(string $fileableType, int $fileableId): array;

    public function create(File $entity): File;

    public function find(int $id): ?File;

    public function delete(int $id): bool;
}
