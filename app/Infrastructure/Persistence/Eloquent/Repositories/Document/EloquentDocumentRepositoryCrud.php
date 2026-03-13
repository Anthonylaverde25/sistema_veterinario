<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\Document\Traits\ResolvesDocumentData;
use App\Infrastructure\Persistence\Mappers\Document\DocumentMapper;
use App\Infrastructure\Persistence\Services\DocumentLineProcessor;
use App\Models\Document as EloquentDocument;
use Illuminate\Support\Facades\DB;

class EloquentDocumentRepositoryCrud implements DocumentRepositoryInterface
{
    use ResolvesDocumentData;

    private const RELATIONS = ['lines.taxes', 'lines.sourceDocument', 'taxSummaries', 'partner', 'documentType', 'status', 'predecessors.documentType', 'predecessors.status', 'successors.documentType', 'successors.status'];

    public function __construct(
        private readonly DocumentLineProcessor $lineProcessor
    ) {}

    public function index(array $filters = []): array
    {
        $query = EloquentDocument::forActiveCompany()->withSum('payments', 'amount');

        if (isset($filters['operation'])) {
            $query->where('operation', $filters['operation']);
        }

        if (isset($filters['status'])) {
            $query->whereHas('status', function ($q) use ($filters) {
                $q->where('key', $filters['status']);
            });
        }

        if (isset($filters['status_key'])) {
            $query->whereHas('status', function ($q) use ($filters) {
                $q->where('key', $filters['status_key']);
            });
        }

        if (isset($filters['document_type_code'])) {
            $query->whereHas('documentType', function ($q) use ($filters) {
                $q->where('code', $filters['document_type_code']);
            });
        }

        if (isset($filters['item_type'])) {
            $query->where('item_type', $filters['item_type']);
        }

        if (isset($filters['only_billable']) && $filters['only_billable']) {
            // Un documento es facturable si es un albarán (DLV/PDLV) en estado entregado/recibido
            // y que aún NO ha sido facturado (no tiene sucesores).
            $query->whereHas('documentType', function ($q) {
                $q->whereIn('code', ['DLV', 'PDLV']);
            })->whereHas('status', function ($q) {
                $q->whereIn('key', ['delivered', 'received', 'delivered_partial']);
            })->doesntHave('successors');
        }

        $documents = $query->with(['partner', 'documentType', 'status'])->paginate(15);

        return [
            'data' => $documents->map(fn (EloquentDocument $doc) => DocumentMapper::toDomain($doc))->toArray(),
            'meta' => [
                'current_page' => $documents->currentPage(),
                'last_page' => $documents->lastPage(),
                'total' => $documents->total(),
            ],
        ];
    }

    public function show(int $id): Document
    {
        $document = EloquentDocument::with(self::RELATIONS)->withSum('payments', 'amount')->findOrFail($id);

        return DocumentMapper::toDomain($document);
    }

    public function create(Document $entity): Document
    {
        return DB::transaction(function () use ($entity) {
            $documentType = $this->resolveDocumentType($entity->getDocumentTypeCode());
            $operation = strtolower($documentType->module) === 'sales' ? 'sale' : 'purchase';

            // Resolve Status ID from payload status_key (or default to 'draft' if missing inside entity payload) -> check via relations
            $statusKey = $entity->toPrimitives()['status_key'] ?? 'draft';
            $documentStatus = $documentType->statuses()->where('key', $statusKey)->first();
            if (! $documentStatus) {
                throw new \InvalidArgumentException("Status '{$statusKey}' is not valid for document type '{$documentType->name}'");
            }

            $primitives = $entity->toPrimitives();
            $primitives['document_type_id'] = $documentType->id;
            $primitives['operation'] = $operation;
            $primitives['document_status_id'] = $documentStatus->id;

            // Partner snapshots
            [$partnerSnapshot, $billingSnapshot] = $this->resolvePartnerSnapshots($entity->getPartnerId());
            $primitives['partner_snapshot'] = $partnerSnapshot;
            $primitives['billing_snapshot'] = $billingSnapshot;

            // Numbering (Deferred if draft)
            [$series, $number, $numberSerie] = $this->resolveNumbering($entity->getNumberSeriesId(), $operation, $statusKey);

            // Architectural improvement: Sync external_reference to number_serie for purchases
            if ($operation === 'purchase' && ! empty($primitives['external_reference'])) {
                $numberSerie = $primitives['external_reference'];
            }

            $primitives['series'] = $series;
            $primitives['number'] = $number;
            $primitives['number_serie'] = $numberSerie;

            // Remove internal entity fields not present in DB
            unset($primitives['status_key'], $primitives['parent_ids']);

            $eloquentDocument = EloquentDocument::create($primitives);

            // Process lines, taxes, and totals
            $rawLines = $entity->getRawLines() ?? [];
            if (! empty($rawLines)) {
                $this->lineProcessor->processLines($eloquentDocument, $rawLines);
            }

            return DocumentMapper::toDomain($eloquentDocument->fresh(self::RELATIONS));
        });
    }

    public function update(Document $entity): Document
    {
        return DB::transaction(function () use ($entity) {
            $eloquentDocument = EloquentDocument::findOrFail($entity->getId());

            // Update header fields
            $primitives = array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value));
            unset($primitives['document_type_id'], $primitives['operation'], $primitives['company_id'], $primitives['parent_ids']);

            if (isset($primitives['status_key'])) {
                $documentType = $eloquentDocument->documentType;
                $documentStatus = $documentType->statuses()->where('key', $primitives['status_key'])->first();
                if (! $documentStatus) {
                    throw new \InvalidArgumentException("Status '{$primitives['status_key']}' is not valid for document type '{$documentType->name}'");
                }
                $primitives['document_status_id'] = $documentStatus->id;

                // Defer numbering logic: if moving to a non-draft status and doesn't have a number, assign it now
                if ($primitives['status_key'] !== 'draft' && is_null($eloquentDocument->number)) {
                    $operation = strtolower($documentType->module) === 'sales' ? 'sale' : 'purchase';
                    $seriesIdToUse = $primitives['number_series_id'] ?? $eloquentDocument->number_series_id;

                    if (! $seriesIdToUse) {
                        $defaultSeries = $documentType->numberSeries()
                            ->where('company_id', $eloquentDocument->company_id)
                            ->first();
                        $seriesIdToUse = $defaultSeries?->id;
                    }

                    if ($seriesIdToUse) {
                        [$series, $number, $numberSerie] = $this->resolveNumbering($seriesIdToUse, $operation, $primitives['status_key']);
                        $primitives['number_series_id'] = $seriesIdToUse;
                        $primitives['series'] = $series;
                        $primitives['number'] = $number;
                        $primitives['number_serie'] = $numberSerie;
                    }
                }

                unset($primitives['status_key']);
            }

            // Architectural improvement: Sync external_reference to number_serie for purchases on update
            $finalOperation = $primitives['operation'] ?? $eloquentDocument->operation;
            $finalExternalRef = $primitives['external_reference'] ?? $eloquentDocument->external_reference;
            if ($finalOperation === 'purchase' && ! empty($finalExternalRef)) {
                $primitives['number_serie'] = $finalExternalRef;
            }

            $eloquentDocument->update($primitives);

            // Re-sync lines if provided
            $rawLines = $entity->getRawLines();
            if (! is_null($rawLines)) {
                $this->lineProcessor->clearExistingLines($eloquentDocument);
                $this->lineProcessor->processLines($eloquentDocument, $rawLines);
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
        $document = EloquentDocument::findOrFail($id);

        return $document->successors()->exists();
    }

    public function addLink(int $parentId, int $childId, string $relationType = 'conversion', ?array $meta = null): void
    {
        $parent = EloquentDocument::findOrFail($parentId);
        $parent->successors()->attach($childId, [
            'relation_type' => $relationType,
            'meta' => $meta ? json_encode($meta) : null,
        ]);
    }
}
