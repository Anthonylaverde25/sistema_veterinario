<?php

namespace App\Http\Resources\NumberSeries;

use App\Domain\Entities\NumberSeries\NumberSeries;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NumberSeriesCreatedResource extends JsonResource
{


    public static $wrap = 'serie';
    public function toArray(Request $request): array
    {
        /** @var NumberSeries $serie */
        $serie = $this->resource;

        return [
            'id' => $serie->getId(),
            'company_id' => $serie->getCompanyId(),
            'document_type_id' => $serie->getDocumentTypeId(),
            'serie' => $serie->getSerie(),
            'year' => $serie->getYear(),
            'current_number' => $serie->getCurrentNumber(),
            'terms' => $serie->getTerms(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Number series created successfully',
        ];
    }
}
