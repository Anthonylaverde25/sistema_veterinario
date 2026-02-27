<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\File;

use App\Domain\Entities\File\File;
use App\Models\File as EloquentFile;

class FileMapper
{
    public static function toDomain(EloquentFile $model): File
    {
        return File::fromPrimitives(
            id: $model->id,
            companyId: $model->company_id,
            fileTypeId: $model->file_type_id,
            fileName: $model->file_name,
            filePath: $model->file_path,
            mimeType: $model->mime_type,
            size: $model->size,
            uploadedBy: $model->uploaded_by,
            fileableId: $model->fileable_id,
            fileableType: $model->fileable_type,
            fileTypeData: $model->relationLoaded('fileType') && $model->fileType ? $model->fileType->toArray() : null,
            uploaderData: $model->relationLoaded('uploader') && $model->uploader ? $model->uploader->toArray() : null,
            createdAt: $model->created_at ? $model->created_at->toIso8601String() : null
        );
    }

    public static function toEloquent(File $entity): EloquentFile
    {
        $model = new EloquentFile();

        if ($entity->getId()) {
            $model->exists = true;
            $model->id = $entity->getId();
        }

        $model->company_id = $entity->getCompanyId();
        $model->file_type_id = $entity->getFileTypeId();
        $model->file_name = $entity->getFileName();
        $model->file_path = $entity->getFilePath();
        $model->mime_type = $entity->getMimeType();
        $model->size = $entity->getSize();
        $model->uploaded_by = $entity->getUploadedBy();
        $model->fileable_id = $entity->getFileableId();
        $model->fileable_type = $entity->getFileableType();

        return $model;
    }
}
