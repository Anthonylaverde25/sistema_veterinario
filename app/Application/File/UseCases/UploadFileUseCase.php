<?php

namespace App\Application\File\UseCases;

use App\Domain\Entities\File\File;
use App\Domain\Entities\File\UploadFileData;
use App\Domain\Interfaces\File\FileRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class UploadFileUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository
    ) {
    }

    public function execute(UploadFileData $data): File
    {
        $uploadedFile = $data->file;
        $fileName = $uploadedFile->getClientOriginalName();
        $mimeType = $uploadedFile->getMimeType();
        $size = $uploadedFile->getSize();

        // Ensure path uses company scoping when tenancy applies. Defaulting to general path for now.
        $path = $uploadedFile->store('tenant_files', 'public');

        $companyId = Auth::user()->active_company_id;

        $entity = new File(
            id: null,
            companyId: $companyId,
            fileTypeId: $data->fileTypeId,
            fileName: $fileName,
            filePath: $path,
            mimeType: $mimeType,
            size: $size,
            uploadedBy: auth()->id(),
            fileableId: $data->fileableId,
            fileableType: $data->fileableType
        );

        return $this->repository->create($entity);
    }
}
