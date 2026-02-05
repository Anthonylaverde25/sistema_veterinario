<?php

namespace App\Http\Controllers\API\DocumentTypes;

use App\Http\Controllers\Controller;
use App\Application\DocumentTypes\Services\DocumentTypeService;
use App\Http\Resources\DocumentTypes\DocumentTypeCollection;
use Illuminate\Http\JsonResponse;

class DocumentTypeActionsController extends Controller
{
    public function __construct(
        private readonly DocumentTypeService $documentTypeService
    ) {
    }

    public function indexByCategory(string $category)
    {
        $documentTypes = $this->documentTypeService->indexByCategory($category);
        return new DocumentTypeCollection($documentTypes);
    }
}
