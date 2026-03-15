<?php

namespace App\Http\Resources\Store;

use App\Domain\Entities\Stores\Store;
use App\Http\Resources\Addresses\AddressResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreUpdatedResource extends JsonResource
{
    public static $wrap = 'store';

    public function toArray(Request $request): array
    {
        /** @var Store $resource */
        $resource = $this->resource;

        return [
            'id' => $resource->getId(),
            'company_id' => $resource->getCompanyId(),
            'name' => $resource->getName(),
            'code' => $resource->getCode(),
            'is_active' => $resource->getIsActive(),
            'address' => ! empty($resource->getAddresses()) ? (new AddressResource($resource->getAddresses()[0]))->resolve() : null,
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Store actualizado exitosamente',
        ];
    }
}
