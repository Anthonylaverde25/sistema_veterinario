<?php

namespace App\Http\Resources\NumberSeries;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class NumberSeriesCollection extends ResourceCollection
{

    public static $wrap = 'number_series';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($numberSeries) {
            $data = [
                'id' => $numberSeries->getId(),
                'company_id' => $numberSeries->getCompanyId(),
                'document_type_id' => $numberSeries->getDocumentTypeId(),
                'serie' => $numberSeries->getSerie(),
                'year' => $numberSeries->getYear(),
                'current_number' => $numberSeries->getCurrentNumber(),
                'terms' => $numberSeries->getTerms(),
            ];

            // Include document_type if loaded
            if ($documentType = $numberSeries->getDocumentType()) {
                $data['document_type'] = [
                    'id' => $documentType->getId(),
                    'name' => $documentType->getName(),
                    'code' => $documentType->getCode(),
                    'description' => $documentType->getDescription(),
                    'category' => $documentType->getCategory(),
                ];
            }

            return $data;
        })->toArray();
    }
}
