<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Document\DocumentMapper;
use App\Models\Document as EloquentDocument;
use App\Models\Company as EloquentCompany;

class EloquentDocumentRepositoryCrud implements DocumentRepositoryInterface
{
    public function index(array $filters = []): array
    {
        $query = EloquentDocument::forActiveCompany();

        if (isset($filters['operation'])) {
            $query->where('operation', $filters['operation']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['document_type_code'])) {
            $query->whereHas('documentType', function ($q) use ($filters) {
                $q->where('code', $filters['document_type_code']);
            });
        }

        $documents = $query->with(['partner', 'documentType'])->paginate(15);

        return [
            'data' => $documents->map(fn(EloquentDocument $doc) => DocumentMapper::toDomain($doc))->toArray(),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'total' => $documents->total(),
            ]
        ];
    }

    public function show(int $id): Document
    {
        $document = EloquentDocument::with(['lines.taxes', 'taxSummaries', 'partner', 'documentType'])->findOrFail($id);
        return DocumentMapper::toDomain($document);
    }

    public function create(Document $document): Document
    {
        $eloquentModel = EloquentDocument::create($document->toPrimitives());

        // Handle lines and taxes if provided in the entity (though usually done in UseCase)
        // For now, simple return of the header
        return DocumentMapper::toDomain($eloquentModel);
    }

    public function update(Document $document): Document
    {
        $eloquentModel = EloquentDocument::findOrFail($document->getId());
        $eloquentModel->update($document->toPrimitives());
        return DocumentMapper::toDomain($eloquentModel);
    }

    public function delete(int $id): bool
    {
        $eloquentModel = EloquentDocument::findOrFail($id);
        return $eloquentModel->delete();
    }
}
