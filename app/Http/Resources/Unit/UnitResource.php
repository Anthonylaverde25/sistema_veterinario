<?php

namespace App\Http\Resources\Unit;

use App\Domain\Entities\Unit\Unit;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitResource extends JsonResource
{
    public static $wrap = 'unit';

    public function toArray(Request $request): array
    {
        /** @var Unit $unit */
        $unit = $this->resource;

        return [
            'id' => $unit->getId(),
            'company_id' => $unit->getCompanyId(),
            'unit_type_id' => $unit->getUnitTypeId(),
            'unit_type_name' => $unit->getUnitTypeName(),
            'code' => $unit->getCode(),
            'name' => $unit->getName(),
        ];
    }
}
