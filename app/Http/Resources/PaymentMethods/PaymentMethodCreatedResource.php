<?php

namespace App\Http\Resources\PaymentMethods;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Domain\Entities\PaymentMethods\PaymentMethod;

class PaymentMethodCreatedResource extends JsonResource
{


    public static $wrap = 'payment_method';

    public function toArray(Request $request): array
    {
        /** @var PaymentMethod $resource */
        $resource = $this->resource;

        return [
            'id' => $resource->getId(),
            'company_id' => $resource->getCompanyId(),
            'name' => $resource->getName(),
            'type' => $resource->getType(),
            'description' => $resource->getDescription(),
            'details' => $resource->getDetails(),
            'is_active' => $resource->getIsActive(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Payment method created successfully',
        ];
    }
}
