<?php

namespace App\Application\DocumentTypes\Services;

use App\Application\DocumentTypes\UseCases\IndexDocumentTypesUseCase;
use App\Application\DocumentTypes\UseCases\ShowDocumentTypeUseCase;
use App\Application\DocumentTypes\UseCases\IndexDocumentTypesByModuleUseCase;

class DocumentTypeService
{
    public function __construct(
        private readonly IndexDocumentTypesUseCase $indexDocumentTypesUseCase,
        private readonly ShowDocumentTypeUseCase $showDocumentTypeUseCase,
        private readonly IndexDocumentTypesByModuleUseCase $indexDocumentTypesByModuleUseCase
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

    public function indexByModule(string $module): array
    {
        return ($this->indexDocumentTypesByModuleUseCase)($module);
    }
}
