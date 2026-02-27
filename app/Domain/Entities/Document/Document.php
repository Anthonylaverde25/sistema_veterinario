<?php

namespace App\Domain\Entities\Document;

use Illuminate\Support\Collection;

class Document
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $company_id,
        private readonly int $document_type_id,
        private readonly ?int $number_series_id,
        private readonly string $operation,
        private readonly ?int $partner_id,
        private readonly string $status,
        private readonly ?string $issue_date,
        private readonly ?string $due_date,
        private readonly ?int $year,
        private readonly ?string $series,
        private readonly ?int $number,
        private readonly ?string $number_serie,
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
        private readonly ?string $cancelled_at,
        private readonly ?array $partner_snapshot,
        private readonly ?array $billing_snapshot,
        private readonly ?string $document_type_name,
        private readonly ?\App\Domain\Entities\Partner\Partner $partner,
        private readonly Collection $lines,
        private readonly Collection $taxSummaries
    ) {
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
            partner_id: $data['partner_id'] ?? null,
            status: $data['status'],
            issue_date: $data['issue_date'] ?? null,
            due_date: $data['due_date'] ?? null,
            year: $data['year'] ?? null,
            series: $data['series'] ?? null,
            number: $data['number'] ?? null,
            number_serie: $data['number_serie'] ?? null,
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
            cancelled_at: $data['cancelled_at'] ?? null,
            partner_snapshot: $data['partner_snapshot'] ?? null,
            billing_snapshot: $data['billing_snapshot'] ?? null,
            document_type_name: $data['document_type_name'] ?? null,
            partner: $partner,
            lines: $lines ?? new Collection(),
            taxSummaries: $taxSummaries ?? new Collection()
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'document_type_id' => $this->document_type_id,
            'number_series_id' => $this->number_series_id,
            'operation' => $this->operation,
            'partner_id' => $this->partner_id,
            'status' => $this->status,
            'issue_date' => $this->issue_date,
            'due_date' => $this->due_date,
            'year' => $this->year,
            'series' => $this->series,
            'number' => $this->number,
            'number_serie' => $this->number_serie,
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
            'cancelled_at' => $this->cancelled_at,
            'partner_snapshot' => $this->partner_snapshot,
            'billing_snapshot' => $this->billing_snapshot,
            'document_type_name' => $this->document_type_name,
        ];
    }

    // ... (getters)

    public function getUpdatedBy(): ?int
    {
        return $this->updated_by;
    }

    public function getCancelledBy(): ?int
    {
        return $this->cancelled_by;
    }

    public function getCancelledAt(): ?string
    {
        return $this->cancelled_at;
    }

    public function getDocumentTypeName(): ?string
    {
        return $this->document_type_name;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function getCompanyId(): int
    {
        return $this->company_id;
    }
    public function getDocumentTypeId(): int
    {
        return $this->document_type_id;
    }
    public function getNumberSeriesId(): ?int
    {
        return $this->number_series_id;
    }
    public function getOperation(): string
    {
        return $this->operation;
    }
    public function getPartnerId(): ?int
    {
        return $this->partner_id;
    }
    public function getStatus(): string
    {
        return $this->status;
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
    public function getCreatedBy(): int
    {
        return $this->created_by;
    }
    public function getIssuedBy(): ?int
    {
        return $this->issued_by;
    }
    public function getPartnerSnapshot(): ?array
    {
        return $this->partner_snapshot;
    }
    public function getBillingSnapshot(): ?array
    {
        return $this->billing_snapshot;
    }
    public function getLines(): Collection
    {
        return $this->lines;
    }
    public function getPartner(): ?\App\Domain\Entities\Partner\Partner
    {
        return $this->partner;
    }
    public function getTaxSummaries(): Collection
    {
        return $this->taxSummaries;
    }
    public function toArray(): array
    {
        return array_merge($this->toPrimitives(), [
            'lines' => $this->lines->map(fn($line) => $line->toArray())->toArray(),
            'tax_summaries' => $this->taxSummaries->map(fn($s) => $s->toArray())->toArray(),
        ]);
    }
}
