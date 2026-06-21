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
            /** @var \App\Models\DocumentType $docType */
            $docType = $model->documentType;
            $data['document_type_name'] = $docType->name;
            $data['document_type_code'] = $docType->code;
        }

        $data['total_paid'] = (float) ($model->payments_sum_amount ?? 0);

        $paymentMethodName = null;
        if ($model->relationLoaded('payments') && $model->payments->isNotEmpty()) {
            /** @var \App\Models\DocumentPayment $firstPayment */
            $firstPayment = $model->payments->first();
            /** @var \App\Models\PaymentMethod|null $pm */
            $pm = $firstPayment->paymentMethod;
            $paymentMethodName = $pm ? $pm->name : null;
        }
        if (! $paymentMethodName && $model->relationLoaded('partner') && $model->partner) {
            /** @var \App\Models\Partner $eloquentPartner */
            $eloquentPartner = $model->partner;
            /** @var \App\Models\PaymentMethod|null $pm */
            $pm = $eloquentPartner->paymentMethod;
            $paymentMethodName = $pm ? $pm->name : null;
        }
        $data['payment_method_name'] = $paymentMethodName;

        if ($model->relationLoaded('status') && $model->status) {
            /** @var \App\Models\DocumentStatus $status */
            $status = $model->status;
            $data['status_key'] = $status->key;
            $data['status'] = [
                'id' => $status->id,
                'key' => $status->key,
                'name' => $status->name,
                'color' => $status->color,
                'icon' => $status->icon,
            ];
        } else {
            $data['status_key'] = null;
            $data['status'] = null;
        }

        if ($model->relationLoaded('predecessors') && $model->predecessors->isNotEmpty()) {
            $data['predecessors'] = $model->predecessors->map(function ($parent) {
                /** @var EloquentDocument $parent */
                /** @var \App\Models\DocumentType|null $docType */
                $docType = $parent->relationLoaded('documentType') ? $parent->documentType : null;
                /** @var \App\Models\DocumentStatus|null $status */
                $status = $parent->relationLoaded('status') ? $parent->status : null;

                return [
                    'id' => $parent->id,
                    'number_serie' => $parent->number_serie,
                    'issue_date' => $parent->issue_date?->format('Y-m-d'),
                    'document_type_name' => $docType ? $docType->name : null,
                    'document_type_code' => $docType ? $docType->code : null,
                    'total' => (float) $parent->total,
                    'total_paid' => (float) ($parent->payments_sum_amount ?? 0),
                    'balance' => round((float) $parent->total - (float) ($parent->payments_sum_amount ?? 0), 2),
                    'status' => $status ? [
                        'name' => $status->name,
                        'color' => $status->color,
                    ] : null,
                ];
            })->toArray();
        } else {
            $data['predecessors'] = [];
        }

        if ($model->relationLoaded('successors') && $model->successors->isNotEmpty()) {
            $data['successors'] = $model->successors->map(function ($child) {
                /** @var EloquentDocument $child */
                /** @var \App\Models\DocumentType|null $docType */
                $docType = $child->relationLoaded('documentType') ? $child->documentType : null;
                /** @var \App\Models\DocumentStatus|null $status */
                $status = $child->relationLoaded('status') ? $child->status : null;

                return [
                    'id' => $child->id,
                    'number_serie' => $child->number_serie,
                    'issue_date' => $child->issue_date?->format('Y-m-d'),
                    'document_type_name' => $docType ? $docType->name : null,
                    'document_type_code' => $docType ? $docType->code : null,
                    'total' => (float) $child->total,
                    'total_paid' => (float) ($child->payments_sum_amount ?? 0),
                    'balance' => round((float) $child->total - (float) ($child->payments_sum_amount ?? 0), 2),
                    'status' => $status ? [
                        'name' => $status->name,
                        'color' => $status->color,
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
        $data = $model->toArray();
        if ($model->relationLoaded('taxRate') && $model->taxRate && $model->taxRate->relationLoaded('taxType') && $model->taxRate->taxType) {
            $data['tax_type_code'] = $model->taxRate->taxType->code;
        } else {
            $data['tax_type_code'] = null;
        }

        return DocumentTaxSummary::fromPrimitives($data);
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
