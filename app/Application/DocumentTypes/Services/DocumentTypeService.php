<?php

namespace App\Application\DocumentTypes\Services;

use App\Application\DocumentTypes\UseCases\IndexDocumentTypesUseCase;
use App\Application\DocumentTypes\UseCases\ShowDocumentTypeUseCase;
use App\Application\DocumentTypes\UseCases\IndexDocumentTypesByCategoryUseCase;

class DocumentTypeService
{
    public function __construct(
        public readonly IndexDocumentTypesUseCase $indexDocumentTypesUseCase,
        public readonly ShowDocumentTypeUseCase $showDocumentTypeUseCase,
        public readonly IndexDocumentTypesByCategoryUseCase $indexDocumentTypesByCategoryUseCase
    ) {
    }

    public function index(): array
    {
        return ($this->indexDocumentTypesUseCase)();
    }

    public function show(int $id)
    {
        return ($this->showDocumentTypeUseCase)($id);
    }

    public function indexByCategory(string $category): array
    {
        return ($this->indexDocumentTypesByCategoryUseCase)($category);
    }
}
