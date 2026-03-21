<?php

namespace App\Domain\Interfaces\Document;

use App\Domain\Entities\Payment\DocumentPayment;
use Illuminate\Support\Collection;

interface PaymentRepositoryInterface
{
    public function create(DocumentPayment $payment): DocumentPayment;

    public function getByDocumentId(int $documentId): Collection;

    public function getTotalPaidByDocumentId(int $documentId): float;
}
