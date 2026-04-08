<?php

namespace App\Domain\Services\Document;

use App\Domain\Entities\Document\Document;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Domain\Interfaces\Document\PaymentRepositoryInterface;
use Illuminate\Support\Facades\Log;

class DocumentPaymentInheritanceService
{
    public function __construct(
        private readonly PaymentRepositoryInterface $paymentRepository,
        private readonly DocumentRepositoryInterface $documentRepository
    ) {
    }

    /**
     * Cáscara vacía para la futura lógica de herencia de pagos.
     */
    public function inheritPayments(Document $source, Document $target): void
    {

        Log::info("DocumentPaymentInheritanceService: Iniciando vinculación entre Origen #{$source->getId()} y Destino #{$target->getId()}");


    }
}
