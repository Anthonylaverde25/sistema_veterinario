<?php

namespace App\Http\Resources\Unit;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UnitCollection extends ResourceCollection
{
    public static $wrap = 'units';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($unit) {
            return [
                'id' => $unit->getId(),
                'company_id' => $unit->getCompanyId(),
                'unit_type_id' => $unit->getUnitTypeId(),
                'unit_type_name' => $unit->getUnitTypeName(),
                'code' => $unit->getCode(),
                'name' => $unit->getName(),
            ];
        })->toArray();
    }
}
