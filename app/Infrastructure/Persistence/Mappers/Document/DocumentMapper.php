<?php

declare(strict_types=1);

namespace App\Infrastructure\Persistence\Mappers\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Entities\Document\DocumentLine;
use App\Domain\Entities\Document\DocumentLineTax;
use App\Domain\Entities\Document\DocumentTaxSummary;
use App\Models\Document as EloquentDocument;
use App\Models\DocumentLine as EloquentDocumentLine;
use App\Models\DocumentLineTax as EloquentDocumentLineTax;
use App\Models\DocumentTaxSummary as EloquentDocumentTaxSummary;
use Illuminate\Support\Collection;

class DocumentMapper
{
    public static function toDomain(EloquentDocument $model): Document
    {
        $lines = $model->relationLoaded('lines')
            ? $model->lines->map(fn (EloquentDocumentLine $line) => self::lineToDomain($line))
            : new Collection;

        $summaries = $model->relationLoaded('taxSummaries')
            ? $model->taxSummaries->map(fn (EloquentDocumentTaxSummary $summary) => self::summaryToDomain($summary))
            : new Collection;

        $partner = $model->relationLoaded('partner') && $model->partner
            ? \App\Infrastructure\Persistence\Eloquent\Mappers\PartnerMapper::toDomain($model->partner)
            : null;

        $data = $model->toArray();
        if ($model->relationLoaded('documentType')) {
            $data['document_type_name'] = $model->documentType->name;
            $data['document_type_code'] = $model->documentType->code;
        }

        $data['total_paid'] = (float) ($model->payments_sum_amount ?? 0);

        if ($model->relationLoaded('status') && $model->status) {
            $data['status_key'] = $model->status->key;
            $data['status'] = [
                'id' => $model->status->id,
                'key' => $model->status->key,
                'name' => $model->status->name,
                'color' => $model->status->color,
                'icon' => $model->status->icon,
            ];
        } else {
            $data['status_key'] = null;
            $data['status'] = null;
        }

        if ($model->relationLoaded('predecessors') && $model->predecessors->isNotEmpty()) {
            $data['predecessors'] = $model->predecessors->map(function ($parent) {
                return [
                    'id' => $parent->id,
                    'number_serie' => $parent->number_serie,
                    'issue_date' => $parent->issue_date?->format('Y-m-d'),
                    'document_type_name' => $parent->relationLoaded('documentType') ? $parent->documentType->name : null,
                    'document_type_code' => $parent->relationLoaded('documentType') ? $parent->documentType->code : null,
                    'total' => (float) $parent->total,
                    'total_paid' => (float) ($parent->payments_sum_amount ?? 0),
                    'balance' => round((float) $parent->total - (float) ($parent->payments_sum_amount ?? 0), 2),
                    'status' => $parent->relationLoaded('status') && $parent->status
                        ? [
                            'name' => $parent->status->name,
                            'color' => $parent->status->color,
                        ] : null,
                ];
            })->toArray();
        } else {
            $data['predecessors'] = [];
        }

        if ($model->relationLoaded('successors') && $model->successors->isNotEmpty()) {
            $data['successors'] = $model->successors->map(function ($child) {
                return [
                    'id' => $child->id,
                    'number_serie' => $child->number_serie,
                    'issue_date' => $child->issue_date?->format('Y-m-d'),
                    'document_type_name' => $child->relationLoaded('documentType') ? $child->documentType->name : null,
                    'document_type_code' => $child->relationLoaded('documentType') ? $child->documentType->code : null,
                    'total' => (float) $child->total,
                    'total_paid' => (float) ($child->payments_sum_amount ?? 0),
                    'balance' => round((float) $child->total - (float) ($child->payments_sum_amount ?? 0), 2),
                    'status' => $child->relationLoaded('status') && $child->status
                        ? [
                            'name' => $child->status->name,
                            'color' => $child->status->color,
                        ] : null,
                ];
            })->toArray();
        } else {
            $data['successors'] = [];
        }

        return Document::fromPrimitives($data, $lines, $summaries, $partner);
    }

    private static function lineToDomain(EloquentDocumentLine $model): DocumentLine
    {
        $taxes = $model->relationLoaded('taxes')
            ? $model->taxes->map(fn (EloquentDocumentLineTax $tax) => self::lineTaxToDomain($tax))
            : new Collection;

        $data = $model->toArray();
        if ($model->relationLoaded('sourceDocument') && $model->sourceDocument) {
            $data['source_document_number'] = $model->sourceDocument->number_serie;
        }

        return DocumentLine::fromPrimitives($data, $taxes);
    }

    private static function lineTaxToDomain(EloquentDocumentLineTax $model): DocumentLineTax
    {
        return DocumentLineTax::fromPrimitives($model->toArray());
    }

    private static function summaryToDomain(EloquentDocumentTaxSummary $model): DocumentTaxSummary
    {
        return DocumentTaxSummary::fromPrimitives($model->toArray());
    }

    public static function toEloquent(Document $entity): EloquentDocument
    {
        $data = $entity->toPrimitives();
        $model = new EloquentDocument($data);
        if ($entity->getId()) {
            $model->exists = true;
            $model->id = $entity->getId();
        }

        return $model;
    }
}
