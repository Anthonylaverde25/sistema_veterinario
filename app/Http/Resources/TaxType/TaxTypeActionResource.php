<?php

namespace App\Http\Resources\TaxType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaxTypeActionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'message' => 'Action performed successfully',
        ];
    }
}
