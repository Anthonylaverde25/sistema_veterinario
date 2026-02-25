<?php

namespace App\Application\FileType\Services;

use App\Application\FileType\UseCases\CreateFileTypeUseCase;
use App\Application\FileType\UseCases\DeleteFileTypeUseCase;
use App\Application\FileType\UseCases\IndexFileTypesUseCase;
use App\Application\FileType\UseCases\ShowFileTypeUseCase;
use App\Application\FileType\UseCases\UpdateFileTypeUseCase;
use App\Domain\Entities\FileType\CreateFileTypeData;
use App\Domain\Entities\FileType\UpdateFileTypeData;
use App\Domain\Entities\FileType\FileType;

class FileTypeService
{
    public function __construct(
        private readonly CreateFileTypeUseCase $createFileTypeUseCase,
        private readonly UpdateFileTypeUseCase $updateFileTypeUseCase,
        private readonly IndexFileTypesUseCase $indexFileTypesUseCase,
        private readonly ShowFileTypeUseCase $showFileTypeUseCase,
        private readonly DeleteFileTypeUseCase $deleteFileTypeUseCase
    ) {
    }

    public function create(CreateFileTypeData $data): FileType
    {
        return $this->createFileTypeUseCase->execute($data);
    }

    public function update(int $id, UpdateFileTypeData $data): FileType
    {
        return $this->updateFileTypeUseCase->execute($id, $data);
    }

    /**
     * @return FileType[]
     */
    public function index(): array
    {
        return $this->indexFileTypesUseCase->execute();
    }

    public function show(int $id): ?FileType
    {
        return $this->showFileTypeUseCase->execute($id);
    }

    public function destroy(int $id): bool
    {
        return $this->deleteFileTypeUseCase->execute($id);
    }
}
