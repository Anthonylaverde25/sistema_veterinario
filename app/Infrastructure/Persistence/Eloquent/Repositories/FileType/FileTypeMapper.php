<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\FileType;

use App\Domain\Entities\FileType\FileType;
use App\Models\FileType as EloquentFileType;

class FileTypeMapper
{
    public static function toDomain(EloquentFileType $model): FileType
    {
        return new FileType(
            id: $model->id,
            companyId: $model->company_id,
            name: $model->name,
            description: $model->description,
            isActive: $model->is_active,
        );
    }

    public static function toEloquent(FileType $entity): EloquentFileType
    {
        $model = new EloquentFileType();

        if ($entity->getId()) {
            $model->exists = true;
            $model->id = $entity->getId();
        }

        $model->company_id = $entity->getCompanyId();
        $model->name = $entity->getName();
        $model->description = $entity->getDescription();
        $model->is_active = $entity->isActive();

        return $model;
    }
}
