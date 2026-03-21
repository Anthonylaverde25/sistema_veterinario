<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Domain\Entities\Payment\DocumentPayment as DocumentPaymentEntity;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RecordPaymentUseCase
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository
    ) {}

    public function execute(int $documentId, CreatePaymentData $data): DocumentPaymentEntity
    {
        return DB::transaction(function () use ($documentId, $data) {
            $document = $this->documentRepository->show($documentId);
            $companyId = $document->getCompanyId();

            // 1. Create the payment record
            $payment = DocumentPaymentEntity::create(
                $documentId,
                $companyId,
                Auth::id(),
                $data
            );

            $savedPayment = $this->paymentRepository->create($payment);

            // 2. Recalculate balances and update status
            $totalPaid = $this->paymentRepository->getTotalPaidByDocumentId($documentId);
            $documentTotal = $document->getTotal();

            $newStatusKey = $this->determineNewStatus($document->getOperation(), $totalPaid, $documentTotal);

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
