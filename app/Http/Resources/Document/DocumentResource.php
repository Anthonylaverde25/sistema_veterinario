<?php

namespace App\Http\Resources\Document;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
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

        return [
            'id' => $document->getId(),
            'company_id' => $document->getCompanyId(),
            'document_type_id' => $document->getDocumentTypeId(),
            'document_type_code' => $document->getDocumentTypeCode(),
            'operation' => $document->getOperation(),
            'status' => $document->getStatus(),
            'issue_date' => $document->getIssueDate(),
            'due_date' => $document->getDueDate(),
            'year' => $document->getYear(),
            'series' => $document->getSeries(),
            'number' => $document->getNumber(),
            'number_serie' => $document->getNumberSerie(),
            'external_reference' => $document->getExternalReference(),
            'currency_id' => $document->getCurrencyId(),
            'subtotal' => $document->getSubtotal(),
            'discount_total' => $document->getDiscountTotal(),
            'tax_total' => $document->getTaxTotal(),
            'total' => $document->getTotal(),
            'partner_id' => $document->getPartnerId(),
            'partner_snapshot' => $document->getPartnerSnapshot(),
            'billing_snapshot' => $document->getBillingSnapshot(),
            'lines' => $document->getLines()->map(fn ($line) => $line->toArray()),
            'tax_summaries' => $document->getTaxSummaries()->map(fn ($summary) => $summary->toArray()),
            // Relaciones faltantes para el frontend
            'partner_name' => $document->getPartnerSnapshot()['name'] ?? 'N/A',
            'document_type_name' => $document->getDocumentTypeName() ?? 'N/A',
            'partner' => $document->getPartner()
                ? new \App\Http\Resources\Partner\PartnerResource($document->getPartner())
                : null,
            'item_type' => $document->getItemType(),
            'total_paid' => $document->getTotalPaid(),
            'predecessors' => $document->getPredecessors(),
            'successors' => $document->getSuccessors(),
        ];
    }
}
