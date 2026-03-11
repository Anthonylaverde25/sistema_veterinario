<?php

namespace App\Domain\Entities\Document;

use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Entities\Document\DTOs\UpdateDocumentData;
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
        private readonly int $created_by,
        private readonly ?int $issued_by,
        private readonly ?int $updated_by,
        private readonly ?int $cancelled_by,
        private readonly ?string $issued_at,
        private readonly ?string $cancelled_at,
        private readonly ?array $partner_snapshot,
        private readonly ?array $billing_snapshot,
        private readonly ?string $notes,
        private readonly ?string $document_type_name,
        private readonly ?string $document_type_code,
        private readonly ?array $status, // {id, key, name, color, icon}
        private readonly ?float $total_paid = 0,
        private readonly ?\App\Domain\Entities\Partner\Partner $partner = null,
        private readonly Collection $lines = new Collection(),
        private readonly Collection $taxSummaries = new Collection(),
        // Raw data for the repository to process
        private readonly ?array $rawLines = null,
        // Transient: used by the repository to resolve document_status_id
        private readonly ?string $status_key = null,
        private readonly ?int $parent_document_id = null,
        private readonly ?array $parent_document = null,
        private readonly array $child_documents = [],
    ) {
        $this->validate();
    }

    /**
     * Factory method to create a new Document from a DTO.
     * Business logic: The entity does NOT know about Eloquent.
     */
    public static function create(CreateDocumentData $data): self
    {
        return new self(
            id: null,
            company_id: $data->company_id,
            document_type_id: null, // Resolved by repository from document_type_code
            number_series_id: $data->number_series_id,
            operation: null, // Resolved by repository from DocumentType module
            item_type: $data->item_type,
            partner_id: $data->partner_id,
            document_status_id: $data->document_status_id,
            issue_date: $data->issue_date,
            due_date: $data->due_date,
            year: $data->issue_date ? (int) date('Y', strtotime($data->issue_date)) : null,
            series: null, // Resolved by repository from NumberSeries
            number: null, // Resolved by repository from NumberSeries
            number_serie: null, // Resolved by repository from NumberSeries
            external_reference: $data->external_reference,
            currency_id: $data->currency_id ?? 1,
            exchange_rate: $data->exchange_rate,
            subtotal: 0, // Calculated by repository after processing lines
            discount_total: 0,
            tax_total: 0,
            total: 0,
            created_by: $data->created_by,
            issued_by: $data->is_issued_flag ? $data->created_by : null,
            updated_by: null,
            cancelled_by: null,
            issued_at: $data->is_issued_flag ? now()->toDateTimeString() : null,
            cancelled_at: null,
            partner_snapshot: null, // Resolved by repository
            billing_snapshot: null, // Resolved by repository
            notes: $data->notes,
            document_type_name: null,
            document_type_code: $data->document_type_code,
            status: null, // Resolved by repository
            partner: null,
            lines: new Collection(),
            taxSummaries: new Collection(),
            rawLines: $data->lines,
            status_key: $data->status_key,
            parent_document_id: $data->parent_document_id ?? null,
            parent_document: null,
            child_documents: [],
        );
    }

    /**
     * Creates a new instance with updated fields from an UpdateDocumentData DTO.
     */
    public function updateFrom(UpdateDocumentData $data): self
    {
        return new self(
            id: $this->id,
            company_id: $this->company_id,
            document_type_id: $this->document_type_id,
            number_series_id: $data->number_series_id ?? $this->number_series_id,
            operation: $this->operation,
            item_type: $data->item_type ?? $this->item_type,
            partner_id: $data->partner_id ?? $this->partner_id,
            document_status_id: $data->document_status_id ?? $this->document_status_id,
            issue_date: $data->issue_date ?? $this->issue_date,
            due_date: $data->due_date ?? $this->due_date,
            year: $this->year,
            series: $this->series,
            number: $this->number,
            number_serie: $this->number_serie,
            external_reference: $data->external_reference ?? $this->external_reference,
            currency_id: $data->currency_id ?? $this->currency_id,
            exchange_rate: $data->exchange_rate ?? $this->exchange_rate,
            subtotal: $this->subtotal,
            discount_total: $this->discount_total,
            tax_total: $this->tax_total,
            total: $this->total,
            created_by: $this->created_by,
            issued_by: $data->issued_by ?? $this->issued_by,
            updated_by: $data->updated_by ?? $this->updated_by,
            cancelled_by: $this->cancelled_by,
            issued_at: $data->issued_at ?? $this->issued_at,
            cancelled_at: $this->cancelled_at,
            partner_snapshot: $this->partner_snapshot,
            billing_snapshot: $this->billing_snapshot,
            notes: $data->notes ?? $this->notes,
            document_type_name: $this->document_type_name,
            document_type_code: $this->document_type_code,
            status: $this->status,
            partner: $this->partner,
            lines: $this->lines,
            taxSummaries: $this->taxSummaries,
            rawLines: $data->lines,
            status_key: $data->status_key,
            total_paid: $this->total_paid,
            parent_document_id: $this->parent_document_id,
            parent_document: $this->parent_document,
            child_documents: $this->child_documents,
        );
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
            document_type_name: $data['document_type_name'] ?? null,
            document_type_code: $data['document_type_code'] ?? null,
            status: $data['status'] ?? null,
            partner: $partner,
            lines: $lines ?? new Collection(),
            taxSummaries: $taxSummaries ?? new Collection(),
            rawLines: null,
            total_paid: (float) ($data['total_paid'] ?? 0),
            parent_document_id: $data['parent_document_id'] ?? null,
            parent_document: $data['parent_document'] ?? null,
            child_documents: $data['child_documents'] ?? [],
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
            'total_paid' => $this->total_paid,
            'status_key' => $this->status_key,
            'parent_document_id' => $this->parent_document_id,
        ];

        // Remove null values that shouldn't be sent in INSERT/UPDATE queries
        return array_filter($primitives, fn($value) => !is_null($value));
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
    public function getDocumentTypeName(): ?string
    {
        return $this->document_type_name;
    }
    public function getDocumentTypeCode(): ?string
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

    public function getParentDocumentId(): ?int
    {
        return $this->parent_document_id;
    }

    public function getParentDocument(): ?array
    {
        return $this->parent_document;
    }

    public function getChildDocuments(): array
    {
        return $this->child_documents;
    }

    public function toArray(): array
    {
        return array_merge($this->toPrimitives(), [
            'id' => $this->id,
            'document_type_name' => $this->document_type_name,
            'status' => $this->status, // Resolved metadata
            'total_paid' => $this->total_paid,
            'parent_document_id' => $this->parent_document_id,
            'parent_document' => $this->parent_document,
            'child_documents' => $this->child_documents,
            'lines' => $this->lines->map(fn($line) => $line->toArray())->toArray(),
            'tax_summaries' => $this->taxSummaries->map(fn($s) => $s->toArray())->toArray(),
        ]);
    }

    private function validate(): void
    {
        if (empty($this->company_id)) {
            throw new \InvalidArgumentException('Company ID is required.');
        }
    }
}
