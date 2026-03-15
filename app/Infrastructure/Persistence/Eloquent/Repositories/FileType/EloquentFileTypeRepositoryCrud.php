<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\FileType;

use App\Domain\Entities\FileType\FileType;
use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;
use App\Models\FileType as EloquentFileType;
use Illuminate\Support\Facades\DB;

class EloquentFileTypeRepositoryCrud implements FileTypeRepositoryInterface
{
    public function all(): array
    {
        $models = EloquentFileType::forActiveCompany()
            ->orderBy('name')
            ->get();

        return $models->map(fn ($model) => FileTypeMapper::toDomain($model))->all();
    }

    public function find(int $id): ?FileType
    {
        $model = EloquentFileType::forActiveCompany()->find($id);

        if (! $model) {
            return null;
        }

        return FileTypeMapper::toDomain($model);
    }

    public function create(FileType $entity): FileType
    {
        $model = EloquentFileType::create($entity->toPrimitives());

        return FileTypeMapper::toDomain($model);
    }

    public function update(FileType $entity): FileType
    {
        $model = EloquentFileType::findOrFail($entity->getId());
        $model->update($entity->toPrimitives());

        return FileTypeMapper::toDomain($model->fresh());
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $model = EloquentFileType::forActiveCompany()->findOrFail($id);

            return $model->delete();
        });
    }
}
