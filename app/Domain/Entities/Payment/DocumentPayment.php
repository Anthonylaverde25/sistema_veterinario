<?php

namespace App\Domain\Entities\Payment;

use App\Domain\Entities\Payment\DTOs\CreatePaymentData;

class DocumentPayment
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
    ) {}

    public static function create(
        int $document_id,
        int $company_id,
        int $created_by,
        CreatePaymentData $data
    ): self {
        return new self(
            id: null,
            document_id: $document_id,
            company_id: $company_id,
            amount: $data->amount,
            payment_date: $data->payment_date,
            payment_method_id: $data->payment_method_id,
            reference: $data->reference,
            notes: $data->notes,
            created_by: $created_by
        );
    }

    public static function fromPrimitives(array $data): self
    {
        return new self(
            id: $data['id'] ?? null,
            document_id: $data['document_id'],
            company_id: $data['company_id'],
            amount: (float) $data['amount'],
            payment_date: $data['payment_date'],
            payment_method_id: $data['payment_method_id'] ?? null,
            reference: $data['reference'] ?? null,
            notes: $data['notes'] ?? null,
            created_by: $data['created_by'],
            created_at: $data['created_at'] ?? null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'document_id' => $this->document_id,
            'company_id' => $this->company_id,
            'amount' => $this->amount,
            'payment_date' => $this->payment_date,
            'payment_method_id' => $this->payment_method_id,
            'reference' => $this->reference,
            'notes' => $this->notes,
            'created_by' => $this->created_by,
            'created_at' => $this->created_at,
        ];
    }
}
