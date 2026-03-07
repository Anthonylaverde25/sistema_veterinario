<?php

namespace App\Application\Document\Services;

use App\Application\Document\UseCases\IndexDocumentsUseCase;
use App\Application\Document\UseCases\ShowDocumentUseCase;
use App\Application\Document\UseCases\CreateDocumentUseCase;
use App\Application\Document\UseCases\UpdateDocumentUseCase;
use App\Application\Document\UseCases\DeleteDocumentUseCase;
use App\Application\Document\UseCases\ConvertDocumentUseCase;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Domain\Entities\Document\Document;

class DocumentService
{
    public function __construct(
        private readonly IndexDocumentsUseCase $indexDocumentsUseCase,
        private readonly ShowDocumentUseCase $showDocumentUseCase,
        private readonly CreateDocumentUseCase $createDocumentUseCase,
        private readonly UpdateDocumentUseCase $updateDocumentUseCase,
        private readonly DeleteDocumentUseCase $deleteDocumentUseCase,
        private readonly ConvertDocumentUseCase $convertDocumentUseCase,
    ) {
    }

    public function index(array $filters = []): array
    {
        return ($this->indexDocumentsUseCase)($filters);
    }

    public function show(int $id): Document
    {
        return ($this->showDocumentUseCase)($id);
    }

    public function create(CreateDocumentData $data): Document
    {
        return $this->createDocumentUseCase->execute($data);
    }

    public function update(int $id, UpdateDocumentData $data): Document
    {
        return $this->updateDocumentUseCase->execute($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->deleteDocumentUseCase->execute($id);
    }

    public function convert(int $sourceId, int $createdBy): Document
    {
        return $this->convertDocumentUseCase->execute($sourceId, $createdBy);
    }
}
