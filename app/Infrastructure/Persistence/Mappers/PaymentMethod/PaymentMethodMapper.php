<?php

namespace App\Infrastructure\Persistence\Mappers\PaymentMethod;

use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Models\PaymentMethod as EloquentPaymentMethod;

class PaymentMethodMapper
{
    public static function toDomain(EloquentPaymentMethod $eloquentPaymentMethod): PaymentMethod
    {
        return PaymentMethod::fromPrimitives(
            $eloquentPaymentMethod
        );
    }

    public static function toEloquent(PaymentMethod $paymentMethod): array
    {
        return $paymentMethod->toPrimitives();
    }
}
