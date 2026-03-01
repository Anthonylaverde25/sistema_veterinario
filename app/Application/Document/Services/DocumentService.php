<?php

namespace App\Application\Document\Services;

use App\Application\Document\UseCases\IndexDocumentsUseCase;
use App\Application\Document\UseCases\ShowDocumentUseCase;
use App\Application\Document\UseCases\CreateDocumentUseCase;

class DocumentService
{
    public function __construct(
        private readonly IndexDocumentsUseCase $indexDocumentsUseCase,
        private readonly ShowDocumentUseCase $showDocumentUseCase,
        private readonly CreateDocumentUseCase $createDocumentUseCase
    ) {
    }

    public function index(array $filters = []): array
    {
        return ($this->indexDocumentsUseCase)($filters);
    }

    public function show(int $id)
    {
        return ($this->showDocumentUseCase)($id);
    }

    public function create(array $data)
    {
        return ($this->createDocumentUseCase)($data);
    }
}
