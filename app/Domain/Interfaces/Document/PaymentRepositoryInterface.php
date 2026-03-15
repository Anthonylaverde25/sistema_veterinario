<?php

namespace App\Domain\Interfaces\Document;

use App\Domain\Entities\Payment\Payment;
use Illuminate\Support\Collection;

interface PaymentRepositoryInterface
{
    public function create(Payment $payment): Payment;

    public function getByDocumentId(int $documentId): Collection;

    public function getTotalPaidByDocumentId(int $documentId): float;
}
