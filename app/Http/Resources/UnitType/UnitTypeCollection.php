<?php

namespace App\Http\Resources\UnitType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UnitTypeCollection extends ResourceCollection
{
    public static $wrap = 'unit_types';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($unitType) {
            return [
                'id' => $unitType->getId(),
                'name' => $unitType->getName(),
            ];
        })->toArray();
    }
}
