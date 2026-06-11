<?php

namespace App\Application\Document\Services;

use App\Application\Document\UseCases\ConvertDocumentUseCase;
use App\Application\Document\UseCases\CreateDocumentUseCase;
use App\Application\Document\UseCases\DeleteDocumentUseCase;
use App\Application\Document\UseCases\DuplicateDocumentUseCase;
use App\Application\Document\UseCases\IndexDocumentsUseCase;
use App\Application\Document\UseCases\ShowDocumentUseCase;
use App\Application\Document\UseCases\UpdateDocumentUseCase;
use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use Illuminate\Support\Facades\Log;

class DocumentService
{
    public function __construct(
        private readonly IndexDocumentsUseCase $indexDocumentsUseCase,
        private readonly ShowDocumentUseCase $showDocumentUseCase,
        private readonly CreateDocumentUseCase $createDocumentUseCase,
        private readonly UpdateDocumentUseCase $updateDocumentUseCase,
        private readonly DeleteDocumentUseCase $deleteDocumentUseCase,
        private readonly ConvertDocumentUseCase $convertDocumentUseCase,
        private readonly DuplicateDocumentUseCase $duplicateDocumentUseCase,
    ) {}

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
        Log::info('REQUEST DESDE EL DOCUMENT SERVICE', [$data]);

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

    public function duplicate(int $id): Document
    {
        return $this->duplicateDocumentUseCase->execute($id);
    }
}
