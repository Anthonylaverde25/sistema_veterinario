<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Services\Document\DocumentLineHydrator;
use App\Domain\Services\Document\DocumentNumberingService;
use App\Domain\Services\Document\DocumentStatusService;
use App\Domain\Services\Document\PartnerSnapshotService;
use App\Infrastructure\Persistence\Mappers\Document\DocumentMapper;
use App\Infrastructure\Persistence\Services\DocumentLineProcessor;
use App\Models\Document as EloquentDocument;
use Illuminate\Support\Facades\DB;

class EloquentDocumentRepositoryCrud implements DocumentRepositoryInterface
{
    private const RELATIONS = ['lines.taxes', 'lines.sourceDocument', 'taxSummaries', 'partner', 'documentType', 'status', 'predecessors.documentType', 'predecessors.status', 'successors.documentType', 'successors.status'];

    public function __construct(
        private readonly DocumentLineProcessor $lineProcessor,
        private readonly PartnerSnapshotService $snapshotService,
        private readonly DocumentNumberingService $numberingService,
        private readonly DocumentStatusService $statusService,
        private readonly DocumentLineHydrator $lineHydrator
    ) {}

    public function index(array $filters = []): array
    {
        $query = EloquentDocument::forActiveCompany()->withSum('payments', 'amount');

        if (isset($filters['operation'])) {
            $query->where('operation', $filters['operation']);
        }
        if (isset($filters['partner_id'])) {
            $query->where('partner_id', $filters['partner_id']);
        }
        if (isset($filters['status_key'])) {
            $statusKeys = is_array($filters['status_key']) ? $filters['status_key'] : [$filters['status_key']];
            $query->whereHas('status', fn ($q) => $q->whereIn('key', $statusKeys));
        }
        if (isset($filters['document_type_code'])) {
            $query->whereHas('documentType', fn ($q) => $q->where('code', $filters['document_type_code']));
        }
        if (isset($filters['item_type'])) {
            $query->where('item_type', $filters['item_type']);
        }
        if (isset($filters['start_date'])) {
            $query->whereDate('issue_date', '>=', $filters['start_date']);
        }
        if (isset($filters['end_date'])) {
            $query->whereDate('issue_date', '<=', $filters['end_date']);
        }

        // Logic for 'only_billable' filter (Grouping Invoices)
        if (isset($filters['only_billable']) && filter_var($filters['only_billable'], FILTER_VALIDATE_BOOLEAN)) {
            $query->whereNotNull('number_serie')
                ->whereHas('lines', function ($q) {
                    $q->whereColumn('quantity', '>', 'processed_quantity');
                });
        }

        if (isset($filters['exclude_active_routes']) && filter_var($filters['exclude_active_routes'], FILTER_VALIDATE_BOOLEAN)) {
            $query->whereDoesntHave('routes', function ($q) {
                $q->whereIn('status', ['scheduled', 'in_progress']);
            });
        }

        $perPage = (int) ($filters['per_page'] ?? 15);
        $documents = $query->with(['partner', 'documentType', 'status'])->paginate($perPage);

        return [
            'data' => $documents->map(fn (EloquentDocument $doc) => DocumentMapper::toDomain($doc))->toArray(),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
            ],
        ];
    }

    public function accounting(array $filters = []): array
    {
        $query = EloquentDocument::query()
            ->where('company_id', \Illuminate\Support\Facades\Auth::user()->active_company_id)
            ->withSum('payments', 'amount')
            ->with([
                'partner.paymentMethod',
                'payments.paymentMethod',
                'documentType',
                'status',
                'taxSummaries.taxRate.taxType',
            ]);

        if (isset($filters['operation'])) {
            $query->where('operation', $filters['operation']);
        }

        if (isset($filters['document_type_code'])) {
            $query->whereHas('documentType', fn ($q) => $q->where('code', $filters['document_type_code']));
        }

        if (isset($filters['status_key'])) {
            $statusKeys = is_array($filters['status_key']) ? $filters['status_key'] : [$filters['status_key']];
            $query->whereHas('status', fn ($q) => $q->whereIn('key', $statusKeys));
        } else {
            $query->whereHas('status', fn ($q) => $q->whereIn('key', ['issued', 'partially_collected', 'partially_paid', 'collected', 'paid']));
        }

        if (isset($filters['start_date'])) {
            $query->whereDate('issue_date', '>=', $filters['start_date']);
        }

        if (isset($filters['end_date'])) {
            $query->whereDate('issue_date', '<=', $filters['end_date']);
        }

        $perPage = (int) ($filters['per_page'] ?? 15);
        $documents = $query->orderBy('issue_date', 'desc')
            ->orderBy('id', 'desc')
            ->paginate($perPage);

        return [
            'data' => $documents->map(fn (EloquentDocument $doc) => DocumentMapper::toDomain($doc))->all(),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'total' => $documents->total(),
                'per_page' => $documents->perPage(),
            ],
        ];
    }

    public function show(int $id): Document
    {
        $document = EloquentDocument::with([
            'lines.taxes',
            'lines.sourceDocument',
            'taxSummaries',
            'partner',
            'documentType',
            'status',
            'predecessors' => fn ($q) => $q->withSum('payments', 'amount')->with(['documentType', 'status']),
            'successors' => fn ($q) => $q->withSum('payments', 'amount')->with(['documentType', 'status']),
        ])->withSum('payments', 'amount')->findOrFail($id);

        return DocumentMapper::toDomain($document);
    }

    public function create(Document $entity): Document
    {
        return DB::transaction(function () use ($entity) {
            $documentType = $this->statusService->resolveTypeByCode($entity->getDocumentTypeCode());
            /** @var \App\Models\DocumentType $documentType */
            $operation = $this->statusService->determineOperation($documentType);
            $statusKey = $entity->getStatusKey() ?? 'draft';
            $statusId = $this->statusService->resolveStatusId($documentType, $statusKey);

            // Enrich snapshots
            [$partnerSnapshot, $billingSnapshot] = $this->snapshotService->generateSnapshots($entity->getPartnerId());

            // Prepare Initial Entity State
            $entity = $entity
                ->assignType($documentType->id, $operation)
                ->assignStatus($statusId, $statusKey)
                ->withPartnerSnapshots($partnerSnapshot, $billingSnapshot);

            // Apply Intelligent Numbering (Service returns updated entity)
            $entity = $this->numberingService->applyNumbering($entity);

            // NEW: Domain-Driven Calculations
            if (! empty($entity->getRawLines())) {
                $hydratedLines = $this->lineHydrator->hydrate($entity->getRawLines());
                $entity = $entity->withHydratedLines($hydratedLines);
            }

            // Persist
            $primitives = $entity->toPrimitives();
            unset($primitives['status_key'], $primitives['parent_ids']);
            $eloquentDocument = EloquentDocument::create($primitives);

            // Relations
            if (! empty($entity->getParentIds())) {
                $eloquentDocument->predecessors()->sync($entity->getParentIds());
            }

            // Lines & Summaries (Now just persistence)
            if (! $entity->getLines()->isEmpty()) {
                $this->lineProcessor->persistLines($eloquentDocument, $entity);
            }

            return DocumentMapper::toDomain($eloquentDocument->fresh(self::RELATIONS));
        });
    }

    public function update(Document $entity): Document
    {
        return DB::transaction(function () use ($entity) {
            $eloquentDocument = EloquentDocument::findOrFail($entity->getId());

            // Capture the series ID from the DTO entity as it might be new
            $originalSeriesId = $entity->getNumberSeriesId();

            /** @var \App\Models\DocumentType $docType */
            $docType = $eloquentDocument->documentType;
            /** @var \App\Models\DocumentStatus $status */
            $status = $eloquentDocument->status;

            // Re-assign status if provided in request
            if ($entity->getStatusKey()) {
                $statusId = $this->statusService->resolveStatusId($docType, $entity->getStatusKey());
                $entity = $entity->assignStatus($statusId, $entity->getStatusKey());
            } else {
                // Ensure entity has current DB status for numbering logic
                $entity = $entity->assignStatus($eloquentDocument->document_status_id, $status->key);
            }

            // Ensure operation is synced for numbering logic
            $entity = $entity->assignType($eloquentDocument->document_type_id, $eloquentDocument->operation);

            // RE-APPLY series ID from DTO explicitly before numbering
            // This is key: we ignore what was in the DB if the entity (DTO) has a series ID
            if ($originalSeriesId) {
                $entity = $entity->withNumbering(
                    $entity->getSeries(),
                    $entity->getNumber(),
                    $entity->getNumberSerie(),
                    $originalSeriesId
                );
            }

            // Apply Intelligent Numbering/Sync
            $entity = $this->numberingService->applyNumbering($entity);

            // Primitives for update
            $primitives = $entity->toPrimitives();

            // For update, we want to be more selective to avoid overwriting with nulls,
            // EXCEPT for number_series_id which we want to force if it came from the DTO.
            $updatePayload = array_filter($primitives, fn ($v) => ! is_null($v));

            // Ensure numbering fields are present if the entity has them
            if ($entity->getNumber()) {
                $updatePayload['number'] = $entity->getNumber();
                $updatePayload['series'] = $entity->getSeries();
                $updatePayload['number_serie'] = $entity->getNumberSerie();
                $updatePayload['number_series_id'] = $entity->getNumberSeriesId();
            }

            // FORCE number_series_id if it's set in the entity, even if no number was generated yet
            if ($entity->getNumberSeriesId()) {
                $updatePayload['number_series_id'] = $entity->getNumberSeriesId();
            }

            // NEW: Domain-Driven Calculations for Update
            if (! is_null($entity->getRawLines())) {
                $hydratedLines = $this->lineHydrator->hydrate($entity->getRawLines());
                $entity = $entity->withHydratedLines($hydratedLines);

                // Merge recalculated totals into the update payload
                $updatePayload['subtotal'] = $entity->getSubtotal();
                $updatePayload['discount_total'] = $entity->getDiscountTotal();
                $updatePayload['tax_total'] = $entity->getTaxTotal();
                $updatePayload['total'] = $entity->getTotal();
            }

            unset($updatePayload['document_type_id'], $updatePayload['operation'], $updatePayload['company_id'], $updatePayload['parent_ids']);

            $eloquentDocument->update($updatePayload);

            if (! is_null($entity->getRawLines())) {
                $this->lineProcessor->clearExistingLines($eloquentDocument);
                $this->lineProcessor->persistLines($eloquentDocument, $entity);
            }

            return DocumentMapper::toDomain($eloquentDocument->fresh(self::RELATIONS));
        });
    }

    public function delete(int $id): bool
    {
        return EloquentDocument::findOrFail($id)->delete();
    }

    public function hasChildren(int $id): bool
    {
        return EloquentDocument::findOrFail($id)->successors()->exists();
    }

    public function addLink(int $parentId, int $childId, string $relationType = 'conversion', ?array $meta = null): void
    {
        EloquentDocument::findOrFail($parentId)->successors()->attach($childId, [
            'relation_type' => $relationType,
            'meta' => $meta ? json_encode($meta) : null,
        ]);
    }

    public function duplicate(Document $entity): Document
    {
        return DB::transaction(function () use ($entity) {
            $original = EloquentDocument::with(['lines.taxes', 'taxSummaries'])->findOrFail($entity->getId());

            $new = $original->replicate(['number', 'series', 'number_serie', 'issued_at', 'issued_by', 'cancelled_at', 'cancelled_by', 'external_reference']);
            $new->issue_date = now();
            $new->due_date = now()->addDays(30);
            $new->year = now()->year;
            /** @var \App\Models\DocumentType $docType */
            $docType = $original->documentType;
            $new->document_status_id = $this->statusService->resolveStatusId($docType, 'draft');
            $new->save();

            /** @var \App\Models\DocumentLine $line */
            foreach ($original->lines as $line) {
                /** @var \App\Models\DocumentLine $newLine */
                $newLine = $line->replicate(['document_id', 'source_document_id', 'source_document_number']);
                $newLine->document_id = $new->id;
                $newLine->save();
                /** @var \App\Models\DocumentLineTax $tax */
                foreach ($line->taxes as $tax) {
                    /** @var \App\Models\DocumentLineTax $newTax */
                    $newTax = $tax->replicate(['document_line_id']);
                    $newTax->document_line_id = $newLine->id;
                    $newTax->save();
                }
            }

            /** @var \App\Models\DocumentTaxSummary $s */
            foreach ($original->taxSummaries as $s) {
                /** @var \App\Models\DocumentTaxSummary $newS */
                $newS = $s->replicate(['document_id']);
                $newS->document_id = $new->id;
                $newS->save();
            }

            return DocumentMapper::toDomain($new->fresh(self::RELATIONS));
        });
    }
}
