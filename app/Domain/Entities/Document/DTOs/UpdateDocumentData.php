<?php

namespace App\Domain\Entities\Document\DTOs;

class UpdateDocumentData
{
    public function __construct(
        public readonly ?int $document_type_id = null,
        public readonly ?int $partner_id = null,
        public readonly ?int $currency_id = null,
        public readonly ?array $lines = null,
        public readonly ?string $status = null,
        public readonly ?string $issue_date = null,
        public readonly ?string $due_date = null,
        public readonly ?float $exchange_rate = null,
        public readonly ?array $partner_snapshot = null,
        public readonly ?array $billing_snapshot = null
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            document_type_id: $data['document_type_id'] ?? null,
            partner_id: $data['partner_id'] ?? null,
            currency_id: $data['currency_id'] ?? null,
            lines: $data['lines'] ?? null,
            status: $data['status'] ?? null,
            issue_date: $data['issue_date'] ?? null,
            due_date: $data['due_date'] ?? null,
            exchange_rate: isset($data['exchange_rate']) ? (float) $data['exchange_rate'] : null,
            partner_snapshot: $data['partner_snapshot'] ?? null,
            billing_snapshot: $data['billing_snapshot'] ?? null
        );
    }
}
