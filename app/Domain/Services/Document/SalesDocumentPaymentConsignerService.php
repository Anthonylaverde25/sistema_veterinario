<?php

namespace App\Domain\Services\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Log;

/**
 * Servicio encargado de consignar los pagos de un documento origen (padre)
 * a un documento destino (hijo) durante el flujo de ventas.
 */
class SalesDocumentPaymentConsignerService
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository
    ) {}

    /**
     * Consigna los pagos del documento origen al hijo y determina su nuevo estado.
     */
    public function consign(Document $source, Document $target): void
    {

        $totalPaid = (float) $source->getTotalPaid();

        // 1. Si no hay pagos en el origen, no hay nada que consignar
        if ($totalPaid <= 0) {
            Log::info('PaymentConsigner: El documento origen no tiene pagos registrados.');

            return;
        }

        // Si el origen es un Ticket (TKT), reasociamos los pagos directamente en lugar de duplicarlos
        if ($source->getDocumentTypeCode() === \App\Enums\DocumentTypeCode::TICKET->value) {
            Log::info("PaymentConsigner: Transfiriendo pagos de Ticket #{$source->getId()} a Factura #{$target->getId()}");

            $this->paymentRepository->reassociatePayments($source->getId(), $target->getId());

            // Determinar y actualizar el nuevo estado de la Factura
            $isFullPayment = round($totalPaid, 2) >= round($target->getTotal(), 2);
            $operation = $target->getOperation() ?? 'sale';

            if ($operation === 'purchase') {
                $newStatus = $isFullPayment ? 'paid' : 'partially_paid';
            } else {
                $newStatus = $isFullPayment ? 'collected' : 'partially_collected';
            }

            $updatedTarget = $target->updateFrom(new \App\Domain\Entities\Document\DTOs\UpdateDocumentData(
                status_key: $newStatus
            ));

            $this->documentRepository->update($updatedTarget);

            return;
        }

        // 2. Calcular cuánto dinero le corresponde a este hijo (limitado por el total del hijo)
        $amountToConsign = min($target->getTotal(), $totalPaid);

        // 3. Registrar el pago por compensación en el hijo
        $paymentData = new \App\Domain\Entities\Payment\DTOs\CreatePaymentData(
            amount: $amountToConsign,
            payment_date: now()->toDateString(),
            payment_method_id: null, // Compensación interna
            reference: 'Consignación automática desde Padre #'.($source->getNumberSerie() ?? $source->getId()),
            notes: 'Pago consignado automáticamente desde el documento origen durante la conversión.'
        );

        $paymentEntity = \App\Domain\Entities\Payment\DocumentPayment::create(
            $target->getId(),
            $target->getCompanyId(),
            auth()->id() ?? 1,
            $paymentData
        );

        $this->paymentRepository->create($paymentEntity);

        // 4. Determinar y Actualizar el nuevo estado de la Factura
        // Comparamos el monto consignado contra el total propio de la factura hijo
        $isFullPayment = round($amountToConsign, 2) >= round($target->getTotal(), 2);

        $operation = $target->getOperation() ?? 'sale';

        if ($operation === 'purchase') {
            $newStatus = $isFullPayment ? 'paid' : 'partially_paid';
        } else {
            $newStatus = $isFullPayment ? 'collected' : 'partially_collected';
        }

        $updatedTarget = $target->updateFrom(new \App\Domain\Entities\Document\DTOs\UpdateDocumentData(
            status_key: $newStatus
        ));

        $this->documentRepository->update($updatedTarget);

    }
}
