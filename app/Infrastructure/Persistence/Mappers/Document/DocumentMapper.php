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
            ? $model->lines->map(fn(EloquentDocumentLine $line) => self::lineToDomain($line))
            : new Collection();

        $summaries = $model->relationLoaded('taxSummaries')
            ? $model->taxSummaries->map(fn(EloquentDocumentTaxSummary $summary) => self::summaryToDomain($summary))
            : new Collection();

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
            $data['status'] = [
                'id' => $model->status->id,
                'key' => $model->status->key,
                'name' => $model->status->name,
                'color' => $model->status->color,
                'icon' => $model->status->icon,
            ];
        } else {
            $data['status'] = null;
        }

        if ($model->relationLoaded('parentDocument') && $model->parentDocument) {
            $data['parent_document'] = [
                'id' => $model->parentDocument->id,
                'number_serie' => $model->parentDocument->number_serie,
                'document_type_name' => $model->parentDocument->relationLoaded('documentType')
                    ? $model->parentDocument->documentType->name
                    : null
            ];
        } else {
            $data['parent_document'] = null;
        }

        return Document::fromPrimitives($data, $lines, $summaries, $partner);
    }

    private static function lineToDomain(EloquentDocumentLine $model): DocumentLine
    {
        $taxes = $model->relationLoaded('taxes')
            ? $model->taxes->map(fn(EloquentDocumentLineTax $tax) => self::lineTaxToDomain($tax))
            : new Collection();

        return DocumentLine::fromPrimitives($model->toArray(), $taxes);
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
