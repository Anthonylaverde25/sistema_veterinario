<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Payment\Payment;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Payment\PaymentMapper;
use App\Models\DocumentPayment;
use Illuminate\Support\Collection;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function create(Payment $payment): Payment
    {
        $model = DocumentPayment::create(PaymentMapper::toPersistence($payment));

        return PaymentMapper::toDomain($model);
    }

    public function getByDocumentId(int $documentId): Collection
    {
        return DocumentPayment::where('document_id', $documentId)
            ->get()
            ->map(fn ($model) => PaymentMapper::toDomain($model));
    }

    public function getTotalPaidByDocumentId(int $documentId): float
    {
        return (float) DocumentPayment::where('document_id', $documentId)->sum('amount');
    }
}
