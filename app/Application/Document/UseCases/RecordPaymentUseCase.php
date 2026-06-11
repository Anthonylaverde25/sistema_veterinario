<?php

namespace App\Application\Document\UseCases;

use App\Application\Document\DTOs\PartialConversionData;
use App\Domain\Entities\Payment\DocumentPayment as DocumentPaymentEntity;
use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Domain\Exceptions\CashRegisterClosedException;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RecordPaymentUseCase
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository,
        private readonly ConvertDocumentUseCase $convertDocumentUseCase,
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository
    ) {}

    public function execute(int $documentId, CreatePaymentData $data): DocumentPaymentEntity
    {
        return DB::transaction(function () use ($documentId, $data) {
            $user = Auth::user();
            $activeSession = null;
            if ($user) {
                $activeSession = $this->cashRegisterRepository->findActiveSessionByUser($user->id, $user->active_company_id);
                if (! $activeSession) {
                    throw new CashRegisterClosedException;
                }
            }

            $document = $this->documentRepository->show($documentId);
            $typeCode = $document->getDocumentTypeCode();
            if (in_array($typeCode, [DocumentTypeCode::CREDIT_NOTE->value, DocumentTypeCode::PURCHASE_CREDIT_NOTE->value], true)) {
                throw new InvalidArgumentException('No se pueden registrar pagos a facturas rectificativas o notas de crédito.');
            }
            $companyId = $document->getCompanyId();
            $totalAmount = (float) $data->amount;

            $cascadedInvoicesInfo = [];
            $distributionPlan = [];
            $tempRemaining = $totalAmount;

            // 1. CASO MANUAL (El usuario envió alocaciones específicas)
            if (! empty($data->allocations)) {
                foreach ($data->allocations as $alloc) {
                    if ($tempRemaining <= 0) {
                        break;
                    }

                    $childId = (int) $alloc['document_id'];
                    $amountToApply = (float) $alloc['amount'];

                    // Validar que el monto no exceda lo que queda del pago total
                    $amountToApply = min($tempRemaining, $amountToApply);

                    if ($amountToApply > 0) {
                        $childInvoice = $this->documentRepository->show($childId);

                        $distributionPlan[] = [
                            'invoice' => $childInvoice,
                            'amount' => $amountToApply,
                        ];

                        $cascadedInvoicesInfo[] = '#'.($childInvoice->getNumberSerie() ?? $childInvoice->getId()).' (M)';
                        $tempRemaining -= $amountToApply;
                    }
                }
            }
            // 2. CASO AUTOMÁTICO (Cascada de Saneamiento Estándar)
            elseif (in_array($document->getDocumentTypeCode(), ['DLV', 'PDLV'])) {
                $childInvoices = $this->getChildInvoicesWithBalance($documentId);

                // 2.1. Primero pagar las facturas que ya existen
                foreach ($childInvoices as $invoice) {
                    if ($tempRemaining <= 0) {
                        break;
                    }

                    $invoiceBalance = (float) $invoice->getBalance();
                    $amountToApply = min($tempRemaining, $invoiceBalance);

                    if ($amountToApply > 0) {
                        $cascadedInvoicesInfo[] = '#'.($invoice->getNumberSerie() ?? $invoice->getId());
                        $distributionPlan[] = [
                            'invoice' => $invoice,
                            'amount' => $amountToApply,
                        ];
                        $tempRemaining -= $amountToApply;
                    }
                }

                // 2.2. FACTURACIÓN PROACTIVA: SOLO si el pago completa el 100% del Albarán
                // $totalPaidAfterThis = (float) $this->paymentRepository->getTotalPaidByDocumentId($documentId) + $totalAmount;
                // $isFullPaymentNow = round($totalPaidAfterThis, 2) >= round($document->getTotal(), 2);

                // if ($isFullPaymentNow && $tempRemaining > 0) {
                //     $hasPendingLines = false;
                //     foreach ($document->getLines() as $line) {
                //         if ($line->getPendingQuantity() > 0) {
                //             $hasPendingLines = true;
                //             break;
                //         }
                //     }

                //     if ($hasPendingLines) {
                //         // Crear la factura final por lo que queda del albarán
                //         $conversionData = new PartialConversionData(
                //             source_id: $documentId,
                //             lines: [], // Vacío = todo lo pendiente
                //             status_key: 'issued', // Factura emitida
                //             created_by: Auth::id(),
                //         );

                //         $newInvoice = $this->convertDocumentUseCase->execute($conversionData);

                //         // Agregar esta nueva factura al plan de pagos
                //         $invoiceBalance = (float) $newInvoice->getBalance();
                //         $amountToApply = min($tempRemaining, $invoiceBalance);

                //         if ($amountToApply > 0) {
                //             $cascadedInvoicesInfo[] = '#'.($newInvoice->getNumberSerie() ?? $newInvoice->getId());
                //             $distributionPlan[] = [
                //                 'invoice' => $newInvoice,
                //                 'amount' => $amountToApply,
                //             ];
                //             $tempRemaining -= $amountToApply;
                //         }
                //     }
                // }
            }

            // 3. Construir Nota de Trazabilidad para el Albarán
            $finalNotes = $data->notes ?? '';
            if (! empty($cascadedInvoicesInfo)) {
                $traceabilityNote = '[Concilió: '.implode(', ', $cascadedInvoicesInfo).']';
                $finalNotes = empty($finalNotes) ? $traceabilityNote : $finalNotes.' '.$traceabilityNote;
            }

            // 4. Registrar el pago completo en el documento de origen (Albarán)
            $finalPaymentData = new CreatePaymentData(
                amount: $tempRemaining,
                payment_date: $data->payment_date,
                payment_method_id: $data->payment_method_id,
                reference: $data->reference,
                notes: $finalNotes
            );

            $payment = DocumentPaymentEntity::create(
                $documentId,
                $companyId,
                Auth::id(),
                $finalPaymentData
            );

            $mainPayment = $this->paymentRepository->create($payment);
            $this->updateDocumentStatus($document, $tempRemaining);

            if ($activeSession) {
                $direction = $document->getOperation() === 'purchase' ? 'out' : 'in';
                $movement = new \App\Domain\Entities\CashRegister\CashRegisterMovement(
                    id: null,
                    cash_register_session_id: $activeSession->id,
                    amount: $mainPayment->amount,
                    direction: $direction,
                    type: 'payment',
                    payment_id: $mainPayment->id,
                    payment_method_id: $mainPayment->payment_method_id,
                    notes: ! empty($mainPayment->notes) ? $mainPayment->notes : 'Pago de documento',
                    created_by: $user->id
                );
                $this->cashRegisterRepository->createMovement($movement);
            }

            // 5. Ejecutar Distribución hacia los documentos de destino (Cascada o Manual)
            foreach ($distributionPlan as $item) {
                $invoice = $item['invoice'];
                $amountToApply = $item['amount'];

                $invoicePaymentData = new CreatePaymentData(
                    amount: $amountToApply,
                    payment_date: $data->payment_date,
                    payment_method_id: $data->payment_method_id,
                    reference: "Cascada desde Albarán #{$document->getNumberSerie()}: {$data->reference}",
                    notes: 'Pago distribuido '.(! empty($data->allocations) ? 'manualmente' : 'automáticamente').' desde el documento de origen.'
                );

                $invoicePayment = DocumentPaymentEntity::create(
                    $invoice->getId(),
                    $companyId,
                    Auth::id(),
                    $invoicePaymentData
                );

                $createdInvoicePayment = $this->paymentRepository->create($invoicePayment);
                $this->updateDocumentStatus($invoice, $amountToApply);

                if ($activeSession) {
                    $direction = $invoice->getOperation() === 'purchase' ? 'out' : 'in';
                    $movement = new \App\Domain\Entities\CashRegister\CashRegisterMovement(
                        id: null,
                        cash_register_session_id: $activeSession->id,
                        amount: $createdInvoicePayment->amount,
                        direction: $direction,
                        type: 'payment',
                        payment_id: $createdInvoicePayment->id,
                        payment_method_id: $createdInvoicePayment->payment_method_id,
                        notes: ! empty($createdInvoicePayment->notes) ? $createdInvoicePayment->notes : 'Pago de documento',
                        created_by: $user->id
                    );
                    $this->cashRegisterRepository->createMovement($movement);
                }
            }

            return $mainPayment;
        });
    }

    private function getChildInvoicesWithBalance(int $parentId): array
    {
        /** @var \App\Models\Document|null $parent */
        $parent = \App\Models\Document::find($parentId);
        if (! $parent) {
            return [];
        }

        /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\Document> $successors */
        $successors = $parent->successors()
            ->withSum('payments', 'amount')
            ->whereHas('documentType', fn ($q) => $q->whereIn('code', ['INV', 'PINV']))
            ->get();

        return $successors
            ->map(fn (\Illuminate\Database\Eloquent\Model $doc) => \App\Infrastructure\Persistence\Mappers\Document\DocumentMapper::toDomain($doc))
            ->filter(fn ($doc) => $doc->getBalance() > 0)
            ->toArray();
    }

    private function updateDocumentStatus(\App\Domain\Entities\Document\Document $document, float $newPaymentAmount): void
    {
        $totalPaid = $this->paymentRepository->getTotalPaidByDocumentId($document->getId());
        $documentTotal = $document->getTotal();

        $newStatusKey = $this->determineNewStatus(
            $document,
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

    private function determineNewStatus(\App\Domain\Entities\Document\Document $document, float $totalPaid, float $documentTotal): ?string
    {
        $typeCode = $document->getDocumentTypeCode() ?? '';
        $operation = $document->getOperation() ?? 'sale';
        $currentStatus = $document->getStatus()['key'] ?? '';

        $epsilon = 0.00001;
        if ($totalPaid <= $epsilon) {
            return null;
        }

        $isFullPayment = round($totalPaid, 2) >= round($documentTotal, 2);

        if (in_array($typeCode, ['DLV', 'PDLV'])) {
            if ($currentStatus === 'invoiced') {
                return 'invoiced';
            }

            // return $isFullPayment ? 'invoiced' : 'pending_invoice';
            return 'pending_invoice';
        }

        if ($isFullPayment) {
            return $operation === 'sale' ? 'collected' : 'paid';
        }

        return $operation === 'sale' ? 'partially_collected' : 'partially_paid';
    }
}
