<?php

namespace App\Http\Resources\NumberSeries;

use App\Domain\Entities\NumberSeries\NumberSeries;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NumberSeriesCreatedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var NumberSeries $serie */
        $serie = $this->resource;

        return [
            'message' => 'Number series created successfully',
            'data' => [
                'id' => $serie->getId(),
                'company_id' => $serie->getCompanyId(),
                'document_type_id' => $serie->getDocumentTypeId(),
                'serie' => $serie->getSerie(),
                'year' => $serie->getYear(),
                'current_number' => $serie->getCurrentNumber(),
                'terms' => $serie->getTerms(),
            ]
        ];
    }
}
