<?php

namespace App\Application\File\UseCases;

use App\Application\File\Support\FileableTypeResolver;
use App\Domain\Entities\File\File;
use App\Domain\Entities\File\UploadFileData;
use App\Domain\Interfaces\File\FileRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class UploadFileUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository,
        private readonly FileableTypeResolver $fileableTypeResolver
    ) {
    }

    public function execute(UploadFileData $data): File
    {
        $fileableModelClass = $this->fileableTypeResolver->resolve($data->fileableType);

        $uploadedFile = $data->file;
        $fileName = $uploadedFile->getClientOriginalName();
        $mimeType = $uploadedFile->getMimeType();
        $size = $uploadedFile->getSize();

        // Ensure path uses company scoping when tenancy applies. Defaulting to general path for now.
        $path = $uploadedFile->store('tenant_files', 'public');

        $companyId = Auth::user()->active_company_id;

        $entity = File::create(
            companyId: $companyId,
            fileTypeId: $data->fileTypeId,
            fileName: $fileName,
            filePath: $path,
            mimeType: $mimeType,
            size: $size,
            uploadedBy: auth()->id(),
            fileableId: $data->fileableId,
            fileableType: $fileableModelClass
        );

        return $this->repository->create($entity);
    }
}
