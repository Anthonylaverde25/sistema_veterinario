<?php

namespace App\Application\File\Services;

use App\Application\File\UseCases\DeleteFileUseCase;
use App\Application\File\UseCases\DownloadFileUseCase;
use App\Application\File\UseCases\IndexFilesUseCase;
use App\Application\File\UseCases\PreviewJsonFileUseCase;
use App\Application\File\UseCases\UploadFileUseCase;
use App\Domain\Entities\File\File;
use App\Domain\Entities\File\UploadFileData;
use Illuminate\Http\UploadedFile;

class FileService
{
    public function __construct(
        private readonly UploadFileUseCase $uploadFileUseCase,
        private readonly DeleteFileUseCase $deleteFileUseCase,
        private readonly IndexFilesUseCase $indexFilesUseCase,
        private readonly DownloadFileUseCase $downloadFileUseCase,
        private readonly PreviewJsonFileUseCase $previewJsonFileUseCase
    ) {
    }

    public function upload(string $fileableType, int $fileableId, UploadedFile $file, ?int $fileTypeId = null): File
    {
        $data = new UploadFileData(
            fileableType: $fileableType,
            fileableId: $fileableId,
            file: $file,
            fileTypeId: $fileTypeId
        );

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

    public function previewJson(int $id): array
    {
        return $this->previewJsonFileUseCase->execute($id);
    }
}
