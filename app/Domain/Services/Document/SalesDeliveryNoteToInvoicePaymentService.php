<?php

namespace App\Domain\Services\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Log;

/**
 * Servicio especializado en la gestión de pagos durante la conversión
 * de Albaranes de Venta a Facturas.
 */
class SalesDeliveryNoteToInvoicePaymentService
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository
    ) {
    }

    /**
     * Punto de entrada para heredar pagos en el flujo de ventas.
     */
    public function processPaymentInheritance(Document $source, Document $target): void
    {
        $sourcePayments = $this->paymentRepository->getByDocumentId($source->getId());
        $sourceTotal = $source->getTotal();



        Log::info("SalesConversion: Procesando pagos de Albarán #{$source->getId()} hacia Factura #{$target->getId()}");

        // Pendiente: Implementar lógica paso a paso
    }
}
