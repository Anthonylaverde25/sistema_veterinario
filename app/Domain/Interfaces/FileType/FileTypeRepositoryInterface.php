<?php

namespace App\Domain\Interfaces\FileType;

use App\Domain\Entities\FileType\FileType;

interface FileTypeRepositoryInterface
{
    /**
     * @return FileType[]
     */
    public function all(): array;

    public function find(int $id): ?FileType;

    public function create(FileType $entity): FileType;

    public function update(FileType $entity): FileType;

    public function delete(int $id): bool;
}
