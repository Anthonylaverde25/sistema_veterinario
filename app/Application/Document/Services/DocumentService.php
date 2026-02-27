<?php

namespace App\Application\Document\Services;

use App\Application\Document\UseCases\IndexDocumentsUseCase;
use App\Application\Document\UseCases\ShowDocumentUseCase;

class DocumentService
{
    public function __construct(
        private readonly IndexDocumentsUseCase $indexDocumentsUseCase,
        private readonly ShowDocumentUseCase $showDocumentUseCase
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
}
