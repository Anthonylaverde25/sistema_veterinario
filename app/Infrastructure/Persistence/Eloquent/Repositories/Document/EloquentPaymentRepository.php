<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Payment\DocumentPayment as DocumentPaymentEntity;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\Payment\DocumentPaymentMapper;
use App\Models\DocumentPayment as DocumentPaymentModel;
use Illuminate\Support\Collection;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function create(DocumentPaymentEntity $payment): DocumentPaymentEntity
    {
        $model = DocumentPaymentModel::create(DocumentPaymentMapper::toPersistence($payment));

        return DocumentPaymentMapper::toDomain($model);
    }

    public function getByDocumentId(int $documentId): Collection
    {
        return DocumentPaymentModel::where('document_id', $documentId)
            ->get()
            ->map(fn ($model) => DocumentPaymentMapper::toDomain($model));
    }

    public function getTotalPaidByDocumentId(int $documentId): float
    {
        return (float) DocumentPaymentModel::where('document_id', $documentId)->sum('amount');
    }

    public function reassociatePayments(int $sourceDocumentId, int $targetDocumentId): void
    {
        $payments = DocumentPaymentModel::where('document_id', $sourceDocumentId)->get();
        foreach ($payments as $payment) {
            $payment->document_id = $targetDocumentId;
            $payment->notes = trim(($payment->notes ?? '')." [Transferido desde Ticket #{$sourceDocumentId}]");
            $payment->save();
        }
    }
}
