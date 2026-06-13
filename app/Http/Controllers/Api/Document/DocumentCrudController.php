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
use App\Models\Document;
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
        $query = Document::query()
            ->where('company_id', Auth::user()->active_company_id)
            ->with([
                'partner.paymentMethod',
                'payments.paymentMethod',
                'documentType',
                'status'
            ]);

        if ($request->has('operation')) {
            $query->where('operation', $request->operation);
        }

        if ($request->has('document_type_code')) {
            $query->whereHas('documentType', fn ($q) => $q->where('code', $request->document_type_code));
        }

        if ($request->has('status')) {
            $statuses = is_array($request->status) ? $request->status : [$request->status];
            $query->whereHas('status', fn ($q) => $q->whereIn('key', $statuses));
        } else {
            $query->whereHas('status', fn ($q) => $q->whereIn('key', ['issued', 'partially_collected', 'partially_paid', 'paid']));
        }

        if ($request->has('start_date')) {
            $query->whereDate('issue_date', '>=', $request->start_date);
        }

        if ($request->has('end_date')) {
            $query->whereDate('issue_date', '<=', $request->end_date);
        }

        $documents = $query->orderBy('issue_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($request->get('per_page', 15));

        $mapped = collect($documents->items())->map(function ($doc) {
            $paymentMethodName = null;
            if ($doc->payments && $doc->payments->isNotEmpty()) {
                $paymentMethodName = $doc->payments->first()->paymentMethod?->name;
            }
            if (!$paymentMethodName && $doc->partner) {
                $paymentMethodName = $doc->partner->paymentMethod?->name;
            }

            return [
                'id' => $doc->id,
                'series' => $doc->series,
                'number' => $doc->number,
                'number_serie' => $doc->number_serie ?? $doc->external_reference ?? '(Borrador)',
                'issue_date' => $doc->issue_date ? $doc->issue_date->format('Y-m-d') : null,
                'partner_name' => $doc->partner_snapshot['name'] ?? ($doc->partner ? $doc->partner->name : 'N/A'),
                'subtotal' => (float) $doc->subtotal,
                'tax_total' => (float) $doc->tax_total,
                'discount_total' => (float) $doc->discount_total,
                'total' => (float) $doc->total,
                'payment_method_name' => $paymentMethodName ?? 'N/A',
                'status' => $doc->status ? [
                    'key' => $doc->status->key,
                    'name' => $doc->status->name,
                    'color' => $doc->status->color,
                ] : null,
            ];
        });

        return response()->json([
            'data' => $mapped,
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
            ],
        ]);
    }

    public function index(Request $request)
    {
        $filters = $request->only(['operation', 'status', 'document_type_code', 'item_type', 'only_billable', 'start_date', 'end_date', 'exclude_active_routes']);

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
