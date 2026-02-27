<?php

namespace App\Domain\Entities\Document\DTOs;

class CreateDocumentData
{
    public function __construct(
        public readonly int $company_id,
        public readonly int $document_type_id,
        public readonly string $operation,
        public readonly ?int $partner_id,
        public readonly int $currency_id,
        public readonly array $lines,
        public readonly ?int $number_series_id = null,
        public readonly ?string $issue_date = null,
        public readonly ?string $due_date = null,
        public readonly float $exchange_rate = 1.0,
        public readonly ?array $partner_snapshot = null,
        public readonly ?array $billing_snapshot = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            company_id: $data['company_id'],
            document_type_id: $data['document_type_id'],
            operation: $data['operation'],
            partner_id: $data['partner_id'] ?? null,
            currency_id: $data['currency_id'],
            lines: $data['lines'] ?? [],
            number_series_id: $data['number_series_id'] ?? null,
            issue_date: $data['issue_date'] ?? null,
            due_date: $data['due_date'] ?? null,
            exchange_rate: (float) ($data['exchange_rate'] ?? 1.0),
            partner_snapshot: $data['partner_snapshot'] ?? null,
            billing_snapshot: $data['billing_snapshot'] ?? null
        );
    }
}
