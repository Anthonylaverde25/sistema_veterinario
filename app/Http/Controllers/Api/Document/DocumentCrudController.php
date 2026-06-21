<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\Services\DocumentService;
use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Requests\Document\UpdateDocumentRequest;
use App\Http\Resources\Document\DocumentCollection;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DocumentCrudController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    public function accounting(Request $request)
    {
        $filters = $request->only(['operation', 'status', 'document_type_code', 'start_date', 'end_date', 'per_page']);

        // Map frontend 'status' to backend 'status_key'
        if (isset($filters['status'])) {
            $filters['status_key'] = $filters['status'];
            unset($filters['status']);
        }

        $result = $this->documentService->accounting($filters);

        return (new \App\Http\Resources\Document\AccountingDocumentCollection(collect($result['data'])))
            ->additional(['meta' => $result['meta']]);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['operation', 'status', 'document_type_code', 'item_type', 'only_billable', 'start_date', 'end_date', 'exclude_active_routes', 'partner_id', 'per_page']);

        // Map frontend 'status' to backend 'status_key'
        if (isset($filters['status'])) {
            $filters['status_key'] = $filters['status'];
            unset($filters['status']);
        }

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
        Log::info('DATA DESDE EL CONTROLADOR', [$request->validated()]);
        $data = CreateDocumentData::fromRequest(
            $request->validated(),
            Auth::user()->active_company_id,
            Auth::id()
        );

        $document = $this->documentService->create($data);

        return (new DocumentResource($document))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateDocumentRequest $request, int $id)
    {
        $data = UpdateDocumentData::fromRequest(
            $request->validated(),
            Auth::id()
        );

        $document = $this->documentService->update($id, $data);

        return new DocumentResource($document);
    }

    public function destroy(int $id)
    {
        $this->documentService->delete($id);

        return response()->json(['message' => 'Document deleted successfully.'], 200);
    }
}
