<?php

namespace App\Application\Document\UseCases;

use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Domain\Entities\Payment\DocumentPayment as DocumentPaymentEntity;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Application\Document\DTOs\PartialConversionData;
use App\Application\Document\UseCases\ConvertDocumentUseCase;

class RecordPaymentUseCase
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository,
        private readonly ConvertDocumentUseCase $convertDocumentUseCase
    ) {}

    public function execute(int $documentId, CreatePaymentData $data): DocumentPaymentEntity
    {
        return DB::transaction(function () use ($documentId, $data) {
            $document = $this->documentRepository->show($documentId);
            $companyId = $document->getCompanyId();
            $totalAmount = (float) $data->amount;

            $cascadedInvoicesInfo = [];
            $distributionPlan = [];

            // 1. Analizar Cascada de Saneamiento si es Albarán para recolectar info de trazabilidad y plan de distribución
            if (in_array($document->getDocumentTypeCode(), ['DLV', 'PDLV'])) {
                $childInvoices = $this->getChildInvoicesWithBalance($documentId);
                $tempRemaining = $totalAmount;

                // 1.1. Primero pagar las facturas que ya existen
                foreach ($childInvoices as $invoice) {
                    if ($tempRemaining <= 0) break;

                    $invoiceBalance = (float) $invoice->getBalance();
                    $amountToApply = min($tempRemaining, $invoiceBalance);

                    if ($amountToApply > 0) {
                        $cascadedInvoicesInfo[] = "#" . ($invoice->getNumberSerie() ?? $invoice->getId());
                        $distributionPlan[] = [
                            'invoice' => $invoice,
                            'amount' => $amountToApply
                        ];
                        $tempRemaining -= $amountToApply;
                    }
                }

                // 1.2. FACTURACIÓN PROACTIVA: Si sobra dinero y el albarán tiene líneas pendientes, facturar el resto.
                if ($tempRemaining > 0) {
                    $hasPendingLines = false;
                    foreach ($document->getLines() as $line) {
                        if ($line->getPendingQuantity() > 0) {
                            $hasPendingLines = true;
                            break;
                        }
                    }

                    if ($hasPendingLines) {
                        // Crear la factura final por lo que queda del albarán
                        $conversionData = new PartialConversionData(
                            source_id: $documentId,
                            lines: [], // Vacío = todo lo pendiente
                            status_key: 'issued', // Factura emitida
                            created_by: Auth::id(),
                        );

                        $newInvoice = $this->convertDocumentUseCase->execute($conversionData);

                        // Agregar esta nueva factura al plan de pagos
                        $invoiceBalance = (float) $newInvoice->getBalance();
                        $amountToApply = min($tempRemaining, $invoiceBalance);

                        if ($amountToApply > 0) {
                            $cascadedInvoicesInfo[] = "#" . ($newInvoice->getNumberSerie() ?? $newInvoice->getId());
                            $distributionPlan[] = [
                                'invoice' => $newInvoice,
                                'amount' => $amountToApply
                            ];
                            $tempRemaining -= $amountToApply;
                        }
                    }
                }
            }

            // 2. Construir Nota de Trazabilidad para el Albarán
            $finalNotes = $data->notes ?? '';
            if (!empty($cascadedInvoicesInfo)) {
                $traceabilityNote = "[Concilió: " . implode(', ', $cascadedInvoicesInfo) . "]";
                $finalNotes = empty($finalNotes) ? $traceabilityNote : $finalNotes . " " . $traceabilityNote;
            }

            // 3. Registrar el pago completo en el documento de origen (Albarán)
            $finalPaymentData = new CreatePaymentData(
                amount: $totalAmount,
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
            $this->updateDocumentStatus($document, $totalAmount);

            // 4. Ejecutar Cascada Real hacia las facturas hijas según el plan (viejas y nuevas)
            foreach ($distributionPlan as $item) {
                /** @var \App\Domain\Entities\Document\Document $invoice */
                $invoice = $item['invoice'];
                $amountToApply = $item['amount'];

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
            }

            return $mainPayment;
        });
    }
    private function getChildInvoicesWithBalance(int $parentId): array
    {
        // Usamos el modelo para buscar sucesores que sean facturas con sus pagos sumados
        /** @var \App\Models\Document|null $parent */
        $parent = \App\Models\Document::find($parentId);
        if (!$parent) return [];

        /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\Document> $successors */
        $successors = $parent->successors()
            ->withSum('payments', 'amount')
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

        // Protocolo Maestro: Albaranes (DLV/PDLV)
        if (in_array($typeCode, ['DLV', 'PDLV'])) {
            // REGLA DE ORO: Si ya está Facturado, no retrocedemos el estado por un pago parcial.
            // El ciclo logístico/fiscal ya se completó por conversión de líneas.
            if ($currentStatus === 'invoiced') {
                return 'invoiced';
            }

            return $isFullPayment ? 'invoiced' : 'pending_invoice';
        }

        // Estándar para Facturas u otros
        if ($isFullPayment) {
            return $operation === 'sale' ? 'collected' : 'paid';
        }

        return $operation === 'sale' ? 'partially_collected' : 'partially_paid';
    }
}
