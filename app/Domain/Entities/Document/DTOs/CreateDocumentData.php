<?php

namespace App\Domain\Entities\Document\DTOs;

class CreateDocumentData
{
    public function __construct(
        public readonly int $company_id,
        public readonly string $document_type_code,
        public readonly string $item_type,
        public readonly ?int $partner_id,
        public readonly string $issue_date,
        public readonly array $lines,
        public readonly int $created_by,
        public readonly ?int $number_series_id = null,
        public readonly ?string $due_date = null,
        public readonly ?int $document_status_id = null,
        public readonly ?string $status_key = 'draft',
        public readonly ?bool $is_issued_flag = false,
        public readonly ?string $notes = null,
        public readonly ?int $currency_id = null,
        public readonly float $exchange_rate = 1.0,
        public readonly array $parent_ids = [],
        public readonly ?string $external_reference = null,
        public readonly ?int $reason_id = null,
        public readonly ?array $meta = null,
    ) {}

    public static function fromRequest(array $data, int $companyId, int $userId): self
    {
        return new self(
            company_id: $companyId,
            document_type_code: $data['document_type_code'],
            item_type: $data['item_type'] ?? 'product',
            partner_id: $data['partner_id'] ?? null,
            issue_date: $data['issue_date'],
            lines: $data['lines'] ?? [],
            created_by: $userId,
            number_series_id: $data['number_series_id'] ?? null,
            due_date: $data['due_date'] ?? null,
            document_status_id: $data['document_status_id'] ?? null,
            status_key: $data['status_key'] ?? 'draft',
            is_issued_flag: ($data['status_key'] ?? '') === 'issued',
            notes: $data['notes'] ?? null,
            currency_id: $data['currency_id'] ?? null,
            exchange_rate: (float) ($data['exchange_rate'] ?? 1.0),
            parent_ids: $data['parent_ids'] ?? [],
            external_reference: $data['external_reference'] ?? null,
            reason_id: $data['reason_id'] ?? null,
            meta: $data['meta'] ?? null,
        );
    }
}
