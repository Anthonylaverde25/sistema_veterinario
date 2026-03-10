<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Document\DTOs\RecordPaymentData;
use App\Domain\Entities\Document\Payment;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecordPaymentUseCase
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository
    ) {
    }

    public function execute(int $documentId, RecordPaymentData $data): Payment
    {
        return DB::transaction(function () use ($documentId, $data) {
            $document = $this->documentRepository->show($documentId);
            $companyId = $document->toPrimitives()['company_id'];

            // 1. Create the payment record
            $payment = Payment::create(
                $documentId,
                $companyId,
                $data->amount,
                $data->payment_date,
                Auth::id(),
                $data->payment_method_id,
                $data->reference,
                $data->notes
            );

            $savedPayment = $this->paymentRepository->create($payment);

            // 2. Recalculate balances and update status
            $totalPaid = $this->paymentRepository->getTotalPaidByDocumentId($documentId);
            $documentTotal = $document->toPrimitives()['total'];

            $newStatusKey = $this->determineNewStatus($document->toPrimitives()['operation'], $totalPaid, $documentTotal);

            if ($newStatusKey) {
                // Update document status using the DTO and the existing entity
                $updateData = new \App\Domain\Entities\Document\DTOs\UpdateDocumentData(
                    status_key: $newStatusKey
                );

                $updatedDocument = $document->updateFrom($updateData);
                $this->documentRepository->update($updatedDocument);
            }

            return $savedPayment;
        });
    }

    private function determineNewStatus(string $operation, float $totalPaid, float $documentTotal): ?string
    {
        $epsilon = 0.00001;
        if ($totalPaid <= $epsilon) {
            return null; // Keep current or issued
        }

        if (round($totalPaid, 2) >= round($documentTotal, 2)) {
            return $operation === 'sale' ? 'collected' : 'paid';
        }

        return $operation === 'sale' ? 'partially_collected' : 'partially_paid';
    }
}
