<?php

namespace App\Http\Controllers\API\Document;

use App\Http\Controllers\Controller;
use App\Application\Document\Services\DocumentService;
use App\Http\Resources\Document\DocumentResource;
use App\Http\Resources\Document\DocumentCollection;
use App\Http\Requests\Document\StoreDocumentRequest;
use Illuminate\Http\Request;

class DocumentCrudController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {
    }

    public function index(Request $request)
    {
        $filters = $request->only(['operation', 'status', 'document_type_code']);
        $result = $this->documentService->index($filters);

        return (new DocumentCollection(collect($result['data'])))
            ->additional(['meta' => $result['meta']]);
    }

    public function show(int $id)
    {
        $document = $this->documentService->show($id);
        return new DocumentResource($document);
    }

    public function store(StoreDocumentRequest $request)
    {
        $document = $this->documentService->create($request->validated());
        return new DocumentResource($document);
    }
}
