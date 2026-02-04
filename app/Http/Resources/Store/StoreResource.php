<?php

namespace App\Http\Resources\Store;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    public static $wrap = 'stores';

    public function toArray(Request $request): array
    {
        return [
            'id' => $this->getId(),
            'company_id' => $this->getCompanyId(),
            'name' => $this->getName(),
            'code' => $this->getCode(),
            'is_active' => $this->getIsActive(),
            'address' => !empty($this->getAddresses()) ? $this->getAddresses()[0] : null,
        ];
    }
}
