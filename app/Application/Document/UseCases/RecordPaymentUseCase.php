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
            $remainingAmount = (float) $data->amount;
            $mainPayment = null;

            // 1. Inicia Cascada de Saneamiento si es Albarán
            if (in_array($document->getDocumentTypeCode(), ['DLV', 'PDLV'])) {
                $childInvoices = $this->getChildInvoicesWithBalance($documentId);

                foreach ($childInvoices as $invoice) {
                    if ($remainingAmount <= 0) break;

                    $invoiceBalance = (float) $invoice->getBalance();
                    $amountToApply = min($remainingAmount, $invoiceBalance);

                    if ($amountToApply > 0) {
                        $invoicePaymentData = new CreatePaymentData(
                            amount: $amountToApply,
                            payment_date: $data->payment_date,
                            payment_method_id: $data->payment_method_id,
                            reference: "Cascada desde Albarán #{$document->getNumberSerie()}: {$data->reference}",
                            notes: "Pago distribuido automáticamente desde el documento de origen."
                        );

                        $invoicePayment = DocumentPaymentEntity::create(
                            $invoice->getId(),
                            $companyId,
                            Auth::id(),
                            $invoicePaymentData
                        );

                        $this->paymentRepository->create($invoicePayment);
                        $this->updateDocumentStatus($invoice, $amountToApply);
                        
                        $remainingAmount -= $amountToApply;
                    }
                }
            }

            // 2. El remanente (o el total si no hubo cascada) se queda en el documento original
            if ($remainingAmount > 0 || $mainPayment === null) {
                $finalPaymentData = new CreatePaymentData(
                    amount: $remainingAmount,
                    payment_date: $data->payment_date,
                    payment_method_id: $data->payment_method_id,
                    reference: $data->reference,
                    notes: $data->notes
                );

                $payment = DocumentPaymentEntity::create(
                    $documentId,
                    $companyId,
                    Auth::id(),
                    $finalPaymentData
                );

                $mainPayment = $this->paymentRepository->create($payment);
                $this->updateDocumentStatus($document, $remainingAmount);
            }

            return $mainPayment;
        });
    }

    private function getChildInvoicesWithBalance(int $parentId): array
    {
        // Usamos el repositorio o el modelo para buscar sucesores que sean facturas
        /** @var \App\Models\Document|null $parent */
        $parent = \App\Models\Document::find($parentId);
        if (!$parent) return [];

        /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\Document> $successors */
        $successors = $parent->successors()
            ->whereHas('documentType', fn($q) => $q->whereIn('code', ['INV', 'PINV']))
            ->get();

        return $successors
            ->map(fn(\App\Models\Document $doc) => \App\Infrastructure\Persistence\Mappers\Document\DocumentMapper::toDomain($doc))
            ->filter(fn($doc) => $doc->getBalance() > 0)
            ->toArray();
    }

    private function updateDocumentStatus(\App\Domain\Entities\Document\Document $document, float $newPaymentAmount): void
    {
        $totalPaid = $this->paymentRepository->getTotalPaidByDocumentId($document->getId());
        $documentTotal = $document->getTotal();

        $newStatusKey = $this->determineNewStatus(
            $document->getDocumentTypeCode() ?? '',
            $document->getOperation() ?? 'sale',
            $totalPaid,
            $documentTotal
        );

        if ($newStatusKey && $newStatusKey !== ($document->getStatus()['key'] ?? '')) {
            $updateData = new \App\Domain\Entities\Document\DTOs\UpdateDocumentData(
                status_key: $newStatusKey
            );

            $updatedDocument = $document->updateFrom($updateData);
            $this->documentRepository->update($updatedDocument);
        }
    }

    private function determineNewStatus(string $typeCode, string $operation, float $totalPaid, float $documentTotal): ?string
    {
        $epsilon = 0.00001;
        if ($totalPaid <= $epsilon) {
            return null;
        }

        $isFullPayment = round($totalPaid, 2) >= round($documentTotal, 2);

        // Protocolo Maestro: Albaranes (DLV/PDLV)
        if (in_array($typeCode, ['DLV', 'PDLV'])) {
            return $isFullPayment ? 'invoiced' : 'pending_invoice';
        }

        // Estándar para Facturas u otros
        if ($isFullPayment) {
            return $operation === 'sale' ? 'collected' : 'paid';
        }

        return $operation === 'sale' ? 'partially_collected' : 'partially_paid';
    }
}
