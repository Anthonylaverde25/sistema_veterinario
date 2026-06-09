<?php

namespace App\Http\Controllers\API\DocumentTypes;

use App\Application\DocumentTypes\Services\DocumentTypeService;
use App\Http\Controllers\Controller;
use App\Http\Resources\DocumentTypes\DocumentTypeCollection;
use App\Models\CancellationReason;
use Illuminate\Http\JsonResponse;

class DocumentTypeActionsController extends Controller
{
    public function __construct(
        private readonly DocumentTypeService $documentTypeService
    ) {}

    public function indexByCategory(string $category)
    {
        $documentTypes = $this->documentTypeService->indexByCategory($category);

        return new DocumentTypeCollection($documentTypes);
    }

    /**
     * Returns the available statuses for a document type by its code.
     */
    public function statusesByCode(string $code): JsonResponse
    {
        $documentType = \App\Models\DocumentType::where('code', $code)->firstOrFail();
        $statuses = $documentType->statuses()->orderBy('sort_order')->get(['document_statuses.id', 'key', 'name', 'color', 'icon', 'is_final', 'sort_order']);

        return response()->json(['statuses' => $statuses]);
    }

    
}
