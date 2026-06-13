<?php

namespace App\Domain\Entities\Document;

use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
use App\Enums\DocumentTypeCode;
use Illuminate\Support\Collection;

class Document
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $company_id,
        private readonly ?int $document_type_id,
        private readonly ?int $number_series_id,
        private readonly ?string $operation,
        private readonly ?string $item_type,
        private readonly ?int $partner_id,
        private readonly ?int $document_status_id,
        private readonly ?string $issue_date,
        private readonly ?string $due_date,
        private readonly ?int $year,
        private readonly ?string $series,
        private readonly ?int $number,
        private readonly ?string $number_serie,
        private readonly ?string $external_reference,
        private readonly int $currency_id,
        private readonly float $exchange_rate,
        private readonly float $subtotal,
        private readonly float $discount_total,
        private readonly float $tax_total,
        private readonly float $total,
        private readonly ?int $created_by,
        private readonly ?int $issued_by,
        private readonly ?int $updated_by,
        private readonly ?int $cancelled_by,
        private readonly ?string $issued_at,
        private readonly ?string $cancelled_at,
        private readonly ?array $partner_snapshot,
        private readonly ?array $billing_snapshot,
        private readonly ?string $notes,
        private readonly ?array $meta,
        private readonly ?string $document_type_name,
        private readonly ?DocumentTypeCode $document_type_code,
        private readonly ?array $status, // {id, key, name, color, icon}
        private readonly ?float $total_paid = 0,
        private readonly ?string $payment_method_name = null,
        private readonly ?\App\Domain\Entities\Partner\Partner $partner = null,
        private readonly Collection $lines = new Collection,
        private readonly Collection $taxSummaries = new Collection,
        // Raw data for the repository to process
        private readonly ?array $rawLines = null,
        // Transient: used by the repository to resolve document_status_id
        private readonly ?string $status_key = null,
        private readonly array $parent_ids = [],
        private readonly array $predecessors = [],
        private readonly array $successors = [],
    ) {
        $this->validate();
    }

    /**
     * Factory method to create a new Document from a DTO.
     */
    public static function create(CreateDocumentData $data): self
    {
        return new self(
            id: null,
            company_id: $data->company_id,
            document_type_id: null,
            number_series_id: $data->number_series_id,
            operation: null,
            item_type: $data->item_type,
            partner_id: $data->partner_id,
            document_status_id: $data->document_status_id,
            issue_date: $data->issue_date,
            due_date: $data->due_date,
            year: $data->issue_date ? (int) date('Y', strtotime($data->issue_date)) : null,
            series: null,
            number: null,
            number_serie: null,
            external_reference: $data->external_reference,
            currency_id: $data->currency_id ?? 1,
            exchange_rate: $data->exchange_rate,
            subtotal: 0,
            discount_total: 0,
            tax_total: 0,
            total: 0,
            created_by: $data->created_by,
            issued_by: $data->is_issued_flag ? $data->created_by : null,
            updated_by: null,
            cancelled_by: null,
            issued_at: $data->is_issued_flag ? now()->toDateTimeString() : null,
            cancelled_at: null,
            partner_snapshot: null,
            billing_snapshot: null,
            notes: $data->notes,
            meta: $data->meta,
            document_type_name: null,
            document_type_code: $data->document_type_code ? DocumentTypeCode::tryFrom($data->document_type_code) : null,
            status: null,
            partner: null,
            lines: new Collection,
            taxSummaries: new Collection,
            rawLines: $data->lines,
            status_key: $data->status_key,
            parent_ids: $data->parent_ids,
            predecessors: [],
            successors: [],
            payment_method_name: null,
        );
    }

    /**
     * Creates a new instance with updated fields from an UpdateDocumentData DTO.
     */
    public function updateFrom(UpdateDocumentData $data): self
    {
        return $this->copy([
            'number_series_id' => $data->number_series_id ?? $this->number_series_id,
            'item_type' => $data->item_type ?? $this->item_type,
            'partner_id' => $data->partner_id ?? $this->partner_id,
            'document_status_id' => $data->document_status_id ?? $this->document_status_id,
            'issue_date' => $data->issue_date ?? $this->issue_date,
            'due_date' => $data->due_date ?? $this->due_date,
            'external_reference' => $data->external_reference ?? $this->external_reference,
            'currency_id' => $data->currency_id ?? $this->currency_id,
            'exchange_rate' => $data->exchange_rate ?? $this->exchange_rate,
            'issued_by' => $data->issued_by ?? $this->issued_by,
            'updated_by' => $data->updated_by ?? $this->updated_by,
            'issued_at' => $data->issued_at ?? $this->issued_at,
            'notes' => $data->notes ?? $this->notes,
            'status_key' => $data->status_key,
            'rawLines' => $data->lines,
        ]);
    }

    /**
     * Internal method to clone the entity with specific changes (Immutability Pattern).
     */
    private function copy(array $changes): self
    {
        return new self(
            id: array_key_exists('id', $changes) ? $changes['id'] : $this->id,
            company_id: $this->company_id,
            document_type_id: array_key_exists('document_type_id', $changes) ? $changes['document_type_id'] : $this->document_type_id,
            number_series_id: array_key_exists('number_series_id', $changes) ? $changes['number_series_id'] : $this->number_series_id,
            operation: array_key_exists('operation', $changes) ? $changes['operation'] : $this->operation,
            item_type: $this->item_type,
            partner_id: $this->partner_id,
            document_status_id: array_key_exists('document_status_id', $changes) ? $changes['document_status_id'] : $this->document_status_id,
            issue_date: $this->issue_date,
            due_date: $this->due_date,
            year: $this->year,
            series: array_key_exists('series', $changes) ? $changes['series'] : $this->series,
            number: array_key_exists('number', $changes) ? $changes['number'] : $this->number,
            number_serie: array_key_exists('number_serie', $changes) ? $changes['number_serie'] : $this->number_serie,
            external_reference: $this->external_reference,
            currency_id: $this->currency_id,
            exchange_rate: $this->exchange_rate,
            subtotal: array_key_exists('subtotal', $changes) ? $changes['subtotal'] : $this->subtotal,
            discount_total: array_key_exists('discount_total', $changes) ? $changes['discount_total'] : $this->discount_total,
            tax_total: array_key_exists('tax_total', $changes) ? $changes['tax_total'] : $this->tax_total,
            total: array_key_exists('total', $changes) ? $changes['total'] : $this->total,
            created_by: $this->created_by,
            issued_by: $this->issued_by,
            updated_by: $this->updated_by,
            cancelled_by: $this->cancelled_by,
            issued_at: $this->issued_at,
            cancelled_at: $this->cancelled_at,
            partner_snapshot: array_key_exists('partner_snapshot', $changes) ? $changes['partner_snapshot'] : $this->partner_snapshot,
            billing_snapshot: array_key_exists('billing_snapshot', $changes) ? $changes['billing_snapshot'] : $this->billing_snapshot,
            notes: $this->notes,
            meta: array_key_exists('meta', $changes) ? $changes['meta'] : $this->meta,
            document_type_name: $this->document_type_name,
            document_type_code: $this->document_type_code,
            status: $this->status,
            total_paid: $this->total_paid,
            partner: $this->partner,
            lines: array_key_exists('lines', $changes) ? $changes['lines'] : $this->lines,
            taxSummaries: array_key_exists('taxSummaries', $changes) ? $changes['taxSummaries'] : $this->taxSummaries,
            rawLines: array_key_exists('rawLines', $changes) ? $changes['rawLines'] : $this->rawLines,
            status_key: array_key_exists('status_key', $changes) ? $changes['status_key'] : $this->status_key,
            parent_ids: $this->parent_ids,
            predecessors: $this->predecessors,
            successors: $this->successors,
            payment_method_name: array_key_exists('payment_method_name', $changes) ? $changes['payment_method_name'] : $this->payment_method_name,
        );
    }

    /**
     * Assigns document type and operation module.
     */
    public function assignType(int $typeId, string $operation): self
    {
        return $this->copy([
            'document_type_id' => $typeId,
            'operation' => $operation,
        ]);
    }

    /**
     * Assigns current status.
     */
    public function assignStatus(int $statusId, ?string $statusKey = null): self
    {
        return $this->copy([
            'document_status_id' => $statusId,
            'status_key' => $statusKey ?? $this->status_key,
        ]);
    }

    /**
     * Assigns official numbering and ensures the series ID is captured.
     */
    public function withNumbering(?string $series, ?int $number, ?string $numberSerie, ?int $numberSeriesId = null): self
    {
        // Business Rule: Avoid re-assigning if already has a number (unless it's the same)
        if ($this->number !== null && $this->number !== $number && $number !== null) {
            throw new \LogicException("Cannot re-assign numbering to a document that already has one: {$this->number_serie}");
        }

        return $this->copy([
            'series' => $series,
            'number' => $number,
            'number_serie' => $numberSerie,
            'number_series_id' => $numberSeriesId ?? $this->number_series_id,
        ]);
    }

    /**
     * Captures partner and billing snapshots.
     */
    public function withPartnerSnapshots(?array $partner, ?array $billing): self
    {
        return $this->copy([
            'partner_snapshot' => $partner,
            'billing_snapshot' => $billing,
        ]);
    }

    /**
     * Updates financial totals.
     */
    public function withTotals(float $subtotal, float $taxTotal, float $total): self
    {
        return $this->copy([
            'subtotal' => $subtotal,
            'tax_total' => $taxTotal,
            'total' => $total,
        ]);
    }

    /**
     * Business Logic: Orchestrates the calculation of all line and document totals.
     * Generates tax summaries and returns a new immutable instance with updated values.
     */
    public function recalculateTotals(): self
    {
        $subtotal = 0;
        $discountTotal = 0;
        $taxTotal = 0;
        $taxSummariesData = [];

        // First, recalculate each line to ensure they have correct internal totals/taxes
        $recalculatedLines = $this->lines->map(fn ($line) => $line->recalculate());

        foreach ($recalculatedLines as $line) {
            $lineSubtotal = $line->getLineSubtotal();
            $lineDiscount = $line->getDiscountAmount();
            $lineTax = $line->getTaxAmount();

            $subtotal += $lineSubtotal;
            $discountTotal += $lineDiscount;
            $taxTotal += $lineTax;

            // Group Taxes for Summary
            foreach ($line->getTaxes() as $tax) {
                $rateId = $tax->getTaxRateId();
                $taxAmount = $tax->getTaxAmount();

                if (! isset($taxSummariesData[$rateId])) {
                    $taxSummariesData[$rateId] = [
                        'document_id' => $this->id ?? 0,
                        'tax_rate_id' => $rateId,
                        'name' => $tax->getName(),
                        'rate' => $tax->getPercentage(),
                        'tax_operation' => $tax->getTaxOperation(),
                        'base_amount' => $lineSubtotal,
                        'tax_amount' => $taxAmount,
                    ];
                } else {
                    $taxSummariesData[$rateId]['base_amount'] += $lineSubtotal;
                    $taxSummariesData[$rateId]['tax_amount'] += $taxAmount;
                }
            }
        }

        $taxSummaries = new Collection(array_map(
            fn ($data) => DocumentTaxSummary::fromPrimitives($data),
            array_values($taxSummariesData)
        ));

        return $this->copy([
            'lines' => $recalculatedLines, // Update the collection with calculated lines
            'subtotal' => round($subtotal, 2),
            'discount_total' => round($discountTotal, 2),
            'tax_total' => round($taxTotal, 2),
            'total' => round($subtotal + $taxTotal, 2),
            'taxSummaries' => $taxSummaries,
        ]);
    }

    public static function fromPrimitives(
        array $data,
        ?Collection $lines = null,
        ?Collection $taxSummaries = null,
        ?\App\Domain\Entities\Partner\Partner $partner = null
    ): self {
        return new self(
            id: $data['id'] ?? null,
            company_id: $data['company_id'],
            document_type_id: $data['document_type_id'],
            number_series_id: $data['number_series_id'] ?? null,
            operation: $data['operation'],
            item_type: $data['item_type'] ?? 'product',
            partner_id: $data['partner_id'] ?? null,
            document_status_id: $data['document_status_id'] ?? null,
            issue_date: $data['issue_date'] ?? null,
            due_date: $data['due_date'] ?? null,
            year: $data['year'] ?? null,
            series: $data['series'] ?? null,
            number: $data['number'] ?? null,
            number_serie: $data['number_serie'] ?? null,
            external_reference: $data['external_reference'] ?? null,
            currency_id: $data['currency_id'],
            exchange_rate: (float) ($data['exchange_rate'] ?? 1),
            subtotal: (float) $data['subtotal'],
            discount_total: (float) ($data['discount_total'] ?? 0),
            tax_total: (float) $data['tax_total'],
            total: (float) $data['total'],
            created_by: $data['created_by'],
            issued_by: $data['issued_by'] ?? null,
            updated_by: $data['updated_by'] ?? null,
            cancelled_by: $data['cancelled_by'] ?? null,
            issued_at: $data['issued_at'] ?? null,
            cancelled_at: $data['cancelled_at'] ?? null,
            partner_snapshot: $data['partner_snapshot'] ?? null,
            billing_snapshot: $data['billing_snapshot'] ?? null,
            notes: $data['notes'] ?? null,
            meta: $data['meta'] ?? null,
            document_type_name: $data['document_type_name'] ?? null,
            document_type_code: (isset($data['document_type_code']) && is_string($data['document_type_code'])) ? DocumentTypeCode::tryFrom($data['document_type_code']) : null,
            status: $data['status'] ?? null,
            partner: $partner,
            lines: $lines ?? new Collection,
            taxSummaries: $taxSummaries ?? new Collection,
            rawLines: null,
            status_key: $data['status_key'] ?? null,
            total_paid: (float) ($data['total_paid'] ?? 0),
            parent_ids: $data['parent_ids'] ?? [],
            predecessors: $data['predecessors'] ?? [],
            successors: $data['successors'] ?? [],
            payment_method_name: $data['payment_method_name'] ?? null,
        );
    }

    public function toPrimitives(): array
    {
        return [
            'company_id' => $this->company_id,
            'document_type_id' => $this->document_type_id,
            'number_series_id' => $this->number_series_id,
            'operation' => $this->operation,
            'item_type' => $this->item_type,
            'partner_id' => $this->partner_id,
            'document_status_id' => $this->document_status_id,
            'issue_date' => $this->issue_date,
            'due_date' => $this->due_date,
            'year' => $this->year,
            'series' => $this->series,
            'number' => $this->number,
            'number_serie' => $this->number_serie,
            'external_reference' => $this->external_reference,
            'currency_id' => $this->currency_id,
            'exchange_rate' => $this->exchange_rate,
            'subtotal' => $this->subtotal,
            'discount_total' => $this->discount_total,
            'tax_total' => $this->tax_total,
            'total' => $this->total,
            'created_by' => $this->created_by,
            'issued_by' => $this->issued_by,
            'updated_by' => $this->updated_by,
            'cancelled_by' => $this->cancelled_by,
            'issued_at' => $this->issued_at,
            'cancelled_at' => $this->cancelled_at,
            'partner_snapshot' => $this->partner_snapshot,
            'billing_snapshot' => $this->billing_snapshot,
            'notes' => $this->notes,
            'meta' => $this->meta,
            'total_paid' => $this->total_paid,
            'document_type_code' => $this->document_type_code?->value,
            'status_key' => $this->status_key,
            'parent_ids' => $this->parent_ids,
            'payment_method_name' => $this->payment_method_name,
        ];
    }

    // --- Getters ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function getDocumentTypeId(): ?int
    {
        return $this->document_type_id;
    }

    public function getNumberSeriesId(): ?int
    {
        return $this->number_series_id;
    }

    public function getOperation(): ?string
    {
        return $this->operation;
    }

    public function getItemType(): ?string
    {
        return $this->item_type;
    }

    public function getPartnerId(): ?int
    {
        return $this->partner_id;
    }

    public function getDocumentStatusId(): ?int
    {
        return $this->document_status_id;
    }

    public function getIssueDate(): ?string
    {
        return $this->issue_date;
    }

    public function getDueDate(): ?string
    {
        return $this->due_date;
    }

    public function getYear(): ?int
    {
        return $this->year;
    }

    public function getSeries(): ?string
    {
        return $this->series;
    }

    public function getNumber(): ?int
    {
        return $this->number;
    }

    public function getNumberSerie(): ?string
    {
        return $this->number_serie;
    }

    public function getExternalReference(): ?string
    {
        return $this->external_reference;
    }

    public function getCurrencyId(): int
    {
        return $this->currency_id;
    }

    public function getExchangeRate(): float
    {
        return $this->exchange_rate;
    }

    public function getSubtotal(): float
    {
        return $this->subtotal;
    }

    public function getDiscountTotal(): float
    {
        return $this->discount_total;
    }

    public function getTaxTotal(): float
    {
        return $this->tax_total;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getTotalPaid(): float
    {
        return $this->total_paid ?? 0.0;
    }

    public function getBalance(): float
    {
        return round($this->total - ($this->total_paid ?? 0), 2);
    }

    public function getCreatedBy(): int
    {
        return $this->created_by;
    }

    public function getIssuedBy(): ?int
    {
        return $this->issued_by;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCancelledBy(): ?int
    {
        return $this->cancelled_by;
    }

    public function getIssuedAt(): ?string
    {
        return $this->issued_at;
    }

    public function getCancelledAt(): ?string
    {
        return $this->cancelled_at;
    }

    public function getPartnerSnapshot(): ?array
    {
        return $this->partner_snapshot;
    }

    public function getBillingSnapshot(): ?array
    {
        return $this->billing_snapshot;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getMeta(): ?array
    {
        return $this->meta;
    }

    public function getDocumentTypeName(): ?string
    {
        return $this->document_type_name;
    }

    public function getDocumentTypeCode(): ?string
    {
        return $this->document_type_code?->value;
    }

    public function getDocumentTypeEnum(): ?DocumentTypeCode
    {
        return $this->document_type_code;
    }

    public function getStatus(): ?array
    {
        return $this->status;
    }

    public function getPartner(): ?\App\Domain\Entities\Partner\Partner
    {
        return $this->partner;
    }

    public function getPaymentMethodName(): ?string
    {
        return $this->payment_method_name;
    }

    public function getLines(): Collection
    {
        return $this->lines;
    }

    public function getTaxSummaries(): Collection
    {
        return $this->taxSummaries;
    }

    public function getRawLines(): ?array
    {
        return $this->rawLines;
    }

    public function getStatusKey(): ?string
    {
        return $this->status_key;
    }

    public function getParentIds(): array
    {
        return $this->parent_ids;
    }

    public function getPredecessors(): array
    {
        return $this->predecessors;
    }

    public function getSuccessors(): array
    {
        return $this->successors;
    }

    /**
     * Business Logic: Injects hydrated lines into the document and triggers
     * the recalculation of all totals and tax summaries.
     */
    public function withHydratedLines(Collection $lines): self
    {
        return $this->copy([
            'lines' => $lines,
        ])->recalculateTotals();
    }

    public function toArray(): array
    {
        return array_merge($this->toPrimitives(), [
            'id' => $this->id,
            'document_type_name' => $this->document_type_name,
            'status' => $this->status,
            'total_paid' => $this->total_paid,
            'parent_ids' => $this->parent_ids,
            'predecessors' => $this->predecessors,
            'successors' => $this->successors,
            'payment_method_name' => $this->payment_method_name,
            'lines' => $this->lines->map(fn ($line) => $line->toArray())->toArray(),
            'tax_summaries' => $this->taxSummaries->map(fn ($s) => $s->toArray())->toArray(),
        ]);
    }

    private function validate(): void
    {
        if (empty($this->company_id)) {
            throw new \InvalidArgumentException('Company ID is required.');
        }

        if (empty($this->created_by) && $this->id === null) {
            throw new \InvalidArgumentException('Created by user ID is required for new documents.');
        }
    }

    /**
     * Business Rule: Determines if the document is eligible for grouping into an invoice.
     */
    public function canBeInvoiced(): bool
    {
        // Must be a delivery note (Sale or Purchase)
        if (! in_array($this->document_type_code, [DocumentTypeCode::DELIVERY_NOTE, DocumentTypeCode::PURCHASE_DELIVERY_NOTE], true)) {
            return false;
        }

        // Must be in a valid status for invoicing
        $billableStatuses = ['delivered', 'received', 'pending_invoice'];
        if (! in_array($this->status_key, $billableStatuses)) {
            return false;
        }

        // MUST have an official series number (Sales only, for purchases external_reference is used)
        if ($this->operation === 'sale' && empty($this->number_serie)) {
            return false;
        }

        // Must have at least one line with pending quantity
        return $this->lines->some(fn ($line) => (float) $line->getQuantity() > (float) $line->getProcessedQuantity());
    }

    public function cancelled(): bool
    {
        return $this->document_type_code === DocumentTypeCode::CREDIT_NOTE;
    }
}
