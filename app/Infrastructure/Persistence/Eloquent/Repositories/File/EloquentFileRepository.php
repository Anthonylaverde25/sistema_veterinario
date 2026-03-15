<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\File;

use App\Domain\Entities\File\File;
use App\Domain\Interfaces\File\FileRepositoryInterface;
use App\Models\File as EloquentFile;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EloquentFileRepository implements FileRepositoryInterface
{
    public function getByFileable(string $fileableType, int $fileableId): array
    {
        $models = EloquentFile::forActiveCompany()
            ->with(['fileType', 'uploader'])
            ->where('fileable_type', $fileableType)
            ->where('fileable_id', $fileableId)
            ->orderBy('created_at', 'desc')
            ->get();

        return $models->map(fn ($model) => FileMapper::toDomain($model))->all();
    }

    public function create(File $entity): File
    {
        $fileableModelClass = $entity->getFileableType();
        $query = $fileableModelClass::query();

        if (method_exists($fileableModelClass, 'scopeForActiveCompany')) {
            $query->forActiveCompany();
        }

        /** @var Model $fileable */
        $fileable = $query->findOrFail($entity->getFileableId());

        $model = $fileable->files()->create($entity->toPrimitives());

        return FileMapper::toDomain($model->load(['fileType', 'uploader']));
    }

    public function find(int $id): ?File
    {
        $model = EloquentFile::forActiveCompany()->find($id);

        if (! $model) {
            return null;
        }

        return FileMapper::toDomain($model);
    }

    public function delete(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $model = EloquentFile::forActiveCompany()->findOrFail($id);

            return $model->delete();
        });
    }
}
