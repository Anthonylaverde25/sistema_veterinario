<?php

namespace App\Domain\Entities\Document\DTOs;

class UpdateDocumentData
{
    public function __construct(
        public readonly ?int $partner_id = null,
        public readonly ?string $item_type = null,
        public readonly ?string $issue_date = null,
        public readonly ?string $due_date = null,
        public readonly ?int $document_status_id = null,
        public readonly ?string $status_key = null,
        public readonly ?string $notes = null,
        public readonly ?array $lines = null,
        public readonly ?int $currency_id = null,
        public readonly ?float $exchange_rate = null,
        public readonly ?int $updated_by = null,
        public readonly ?int $issued_by = null,
        public readonly ?string $issued_at = null,
        public readonly ?int $number_series_id = null,
        public readonly ?string $external_reference = null,
    ) {
    }

    public static function fromRequest(array $data, int $userId): self
    {
        return new self(
            partner_id: $data['partner_id'] ?? null,
            item_type: $data['item_type'] ?? null,
            issue_date: $data['issue_date'] ?? null,
            due_date: $data['due_date'] ?? null,
            document_status_id: $data['document_status_id'] ?? null,
            status_key: $data['status_key'] ?? null,
            notes: $data['notes'] ?? null,
            lines: $data['lines'] ?? null,
            currency_id: $data['currency_id'] ?? null,
            exchange_rate: isset($data['exchange_rate']) ? (float) $data['exchange_rate'] : null,
            updated_by: $userId,
            issued_by: ($data['status_key'] ?? null) === 'issued' ? $userId : null,
            issued_at: ($data['status_key'] ?? null) === 'issued' ? now()->toDateTimeString() : null,
            number_series_id: $data['number_series_id'] ?? null,
            external_reference: $data['external_reference'] ?? null,
        );
    }
}
