<?php

namespace App\Http\Resources\Store;

use App\Http\Resources\Addresses\AddressResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class StoreCollection extends ResourceCollection
{
    public static $wrap = 'stores';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($store) {
            return [
                'id' => $store->getId(),
                'company_id' => $store->getCompanyId(),
                'name' => $store->getName(),
                'code' => $store->getCode(),
                'is_active' => $store->getIsActive(),
                'address' => !empty($store->getAddresses()) ? (new AddressResource($store->getAddresses()[0]))->resolve() : null,
            ];
        })->toArray();
    }


}
