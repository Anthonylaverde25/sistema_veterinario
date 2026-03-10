<?php

namespace App\Domain\Entities\Document;

class Payment
{
    public function __construct(
        public readonly ?int $id,
        public readonly int $document_id,
        public readonly int $company_id,
        public readonly float $amount,
        public readonly string $payment_date,
        public readonly ?int $payment_method_id,
        public readonly ?string $reference,
        public readonly ?string $notes,
        public readonly int $created_by,
        public readonly ?string $created_at = null
    ) {
    }

    public static function create(
        int $document_id,
        int $company_id,
        float $amount,
        string $payment_date,
        int $created_by,
        ?int $payment_method_id = null,
        ?string $reference = null,
        ?string $notes = null
    ): self {
        return new self(
            null,
            $document_id,
            $company_id,
            $amount,
            $payment_date,
            $payment_method_id,
            $reference,
            $notes,
            $created_by
        );
    }
}
