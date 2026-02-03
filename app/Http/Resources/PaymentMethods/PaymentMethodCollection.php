<?php

namespace App\Http\Resources\PaymentMethods;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PaymentMethodCollection extends ResourceCollection
{
    public static $wrap = 'payment_methods';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($paymentMethod) {
            return [
                'id' => $paymentMethod->getId(),
                'company_id' => $paymentMethod->getCompanyId(),
                'name' => $paymentMethod->getName(),
                'type' => $paymentMethod->getType(),
                'description' => $paymentMethod->getDescription(),
                'details' => $paymentMethod->getDetails(),
                'is_active' => $paymentMethod->getIsActive(),
            ];
        })->toArray();
    }
}
