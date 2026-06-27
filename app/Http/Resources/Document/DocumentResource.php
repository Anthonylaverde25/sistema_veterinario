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
            'lines' => $document->getLines()->map(function ($line) {
                $lineArray = $line->toArray();
                if ($line->getItemId()) {
                    $profile = \Illuminate\Support\Facades\DB::table('item_physical_profiles')
                        ->where('item_id', $line->getItemId())
                        ->first();
                    $lineArray['has_serials'] = $profile ? (bool) $profile->has_serials : false;
                    $lineArray['has_batches'] = $profile ? (bool) $profile->has_batches : false;
                } else {
                    $lineArray['has_serials'] = false;
                    $lineArray['has_batches'] = false;
                }

                return $lineArray;
            }),
            'tax_summaries' => $document->getTaxSummaries()->map(fn ($summary) => $summary->toArray()),
            // Relaciones faltantes para el frontend
            'partner_name' => $document->getPartnerSnapshot()['name'] ?? 'N/A',
            'document_type_name' => $document->getDocumentTypeName() ?? 'N/A',
            'partner' => $document->getPartner()
                ? new \App\Http\Resources\Partner\PartnerResource($document->getPartner())
                : null,
            'item_type' => $document->getItemType(),
            'total_paid' => $document->getTotalPaid(),
            'invoiced_amount' => $this->calculateInvoicedAmount($document),
            'pending_invoicing_amount' => round($document->getTotal() - $this->calculateInvoicedAmount($document), 2),
            'predecessors' => $document->getPredecessors(),
            'successors' => $document->getSuccessors(),
        ];
    }

    private function calculateInvoicedAmount(\App\Domain\Entities\Document\Document $document): float
    {
        // Solo aplica a Albaranes
        if (! in_array($document->getDocumentTypeCode(), ['DLV', 'PDLV'])) {
            return 0;
        }

        // Sumar el total de los sucesores que sean facturas
        $total = 0;
        foreach ($document->getSuccessors() as $successor) {
            $typeCode = $successor['document_type_code'] ?? '';
            if (in_array($typeCode, ['INV', 'PINV'])) {
                $total += (float) ($successor['total'] ?? 0);
            }
        }

        return round($total, 2);
    }
}
