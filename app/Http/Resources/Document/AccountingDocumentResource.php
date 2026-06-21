<?php

declare(strict_types=1);

namespace App\Http\Resources\Document;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountingDocumentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \App\Domain\Entities\Document\Document $document */
        $document = $this->resource;

        $status = $document->getStatus();

        return [
            'id' => $document->getId(),
            'series' => $document->getSeries(),
            'number' => $document->getNumber(),
            'number_serie' => $document->getNumberSerie() ?? $document->getExternalReference() ?? '(Borrador)',
            'issue_date' => $document->getIssueDate() ? date('Y-m-d', strtotime($document->getIssueDate())) : null,
            'partner_name' => $document->getPartnerSnapshot()['name'] ?? ($document->getPartner() ? $document->getPartner()->getName() : 'N/A'),
            'subtotal' => $document->getSubtotal(),
            'tax_total' => $document->getTaxTotal(),
            'tax_summaries' => $document->getTaxSummaries()->map(fn ($summary) => $summary->toArray()),
            'discount_total' => $document->getDiscountTotal(),
            'total' => $document->getTotal(),
            'payment_method_name' => $document->getPaymentMethodName() ?? 'N/A',
            'status' => $status ? [
                'key' => $status['key'] ?? null,
                'name' => $status['name'] ?? null,
                'color' => $status['color'] ?? null,
            ] : null,
        ];
    }
}
