<?php

namespace App\Application\File\Services;

use App\Application\File\UseCases\DeleteFileUseCase;
use App\Application\File\UseCases\DownloadFileUseCase;
use App\Application\File\UseCases\IndexFilesUseCase;
use App\Application\File\UseCases\UploadFileUseCase;
use App\Domain\Entities\File\File;
use App\Domain\Entities\File\UploadFileData;

class FileService
{
    public function __construct(
        private readonly UploadFileUseCase $uploadFileUseCase,
        private readonly DeleteFileUseCase $deleteFileUseCase,
        private readonly IndexFilesUseCase $indexFilesUseCase,
        private readonly DownloadFileUseCase $downloadFileUseCase
    ) {
    }

    public function upload(UploadFileData $data): File
    {
        return $this->uploadFileUseCase->execute($data);
    }

    public function destroy(int $id): bool
    {
        return $this->deleteFileUseCase->execute($id);
    }

    /**
     * @param string $fileableType
     * @param int $fileableId
     * @return File[]
     */
    public function index(string $fileableType, int $fileableId): array
    {
        return $this->indexFilesUseCase->execute($fileableType, $fileableId);
    }

    public function download(int $id): ?File
    {
        return $this->downloadFileUseCase->execute($id);
    }
}
