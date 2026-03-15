<?php

namespace App\Domain\Interfaces\PaymentMethods;

use App\Domain\Entities\PaymentMethods\PaymentMethod;

interface PaymentMethodRepositoryActionInterface
{
    public function create(PaymentMethod $paymentMethod): PaymentMethod;

    public function update(PaymentMethod $paymentMethod): PaymentMethod;

    public function delete(int $id): bool;

    public function changeStatus(int $id, bool $status): bool;
}
