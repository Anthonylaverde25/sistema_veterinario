<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MobileAuthResource extends JsonResource
{
    /**
     * @param  array  $resource  ['employee' => array, 'token' => string]
     */
    public function __construct(array $resource)
    {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        return [
            'employee' => $this->resource['employee'],
            'token' => $this->resource['token'],
            'token_type' => 'Bearer',
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Bienvenido de vuelta, técnico.',
        ];
    }
}
