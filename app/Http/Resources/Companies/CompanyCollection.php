<?php

namespace App\Http\Resources\Companies;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CompanyCollection extends ResourceCollection
{
    public static $wrap = 'companies';
    public function toArray(Request $request): array
    {
        return parent::toArray($request);
    }
    public function with(Request $request): array
    {
        return [
            'meta' => [
                'total' => $this->total(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'last_page' => $this->lastPage(),
                'from' => $this->firstItem(),
                'to' => $this->lastItem(),
            ],
        ];
    }

    // public function toArray(Request $request): array
    // {
    //     return [
    //         'data' => $this->collection,
    //         'meta' => [
    //             'total' => $this->total() ?? count($this->collection),
    //             'current_page' => $this->currentPage() ?? 1,
    //             'last_page' => $this->lastPage() ?? 1,
    //             'per_page' => $this->perPage() ?? 15,
    //         ],
    //     ];
    // }
}
