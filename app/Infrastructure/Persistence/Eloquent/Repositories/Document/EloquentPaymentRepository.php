<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Document;

use App\Domain\Entities\Document\Payment;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use App\Models\DocumentPayment;
use Illuminate\Support\Collection;

class EloquentPaymentRepository implements PaymentRepositoryInterface
{
    public function create(Payment $payment): Payment
    {
        $model = DocumentPayment::create([
            'document_id' => $payment->document_id,
            'company_id' => $payment->company_id,
            'amount' => $payment->amount,
            'payment_date' => $payment->payment_date,
            'payment_method_id' => $payment->payment_method_id,
            'reference' => $payment->reference,
            'notes' => $payment->notes,
            'created_by' => $payment->created_by,
        ]);

        return new Payment(
            $model->id,
            $model->document_id,
            $model->company_id,
            (float) $model->amount,
            $model->payment_date->format('Y-m-d'),
            $model->payment_method_id,
            $model->reference,
            $model->notes,
            $model->created_by,
            $model->created_at->toDateTimeString()
        );
    }

    public function getByDocumentId(int $documentId): Collection
    {
        return DocumentPayment::where('document_id', $documentId)
            ->get()
            ->map(fn($model) => new Payment(
                $model->id,
                $model->document_id,
                $model->company_id,
                (float) $model->amount,
                $model->payment_date->format('Y-m-d'),
                $model->payment_method_id,
                $model->reference,
                $model->notes,
                $model->created_by,
                $model->created_at->toDateTimeString()
            ));
    }

    public function getTotalPaidByDocumentId(int $documentId): float
    {
        return (float) DocumentPayment::where('document_id', $documentId)->sum('amount');
    }
}
