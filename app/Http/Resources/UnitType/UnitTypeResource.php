<?php

namespace App\Http\Resources\UnitType;

use App\Domain\Entities\UnitType\UnitType;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UnitTypeResource extends JsonResource
{
    public static $wrap = 'unit_type';

    public function toArray(Request $request): array
    {
        /** @var UnitType $unitType */
        $unitType = $this->resource;

        return [
            'id' => $unitType->getId(),
            'name' => $unitType->getName(),
            'applicability' => $unitType->getApplicability(),
            'units' => $this->when($unitType->getUnits() !== null, function () use ($unitType) {
                return \App\Http\Resources\Unit\UnitResource::collection(
                    collect($unitType->getUnits())->map(fn ($unit) => $unit) // Ensure it's a collection of entities/models for resource collection
                );
            }),
        ];
    }
}
