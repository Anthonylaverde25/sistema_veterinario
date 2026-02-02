<?php

namespace App\Http\Resources\Companies;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SetDefaultContactResource extends JsonResource
{
    public function __construct($resource = null)
    {
        parent::__construct($resource);
    }

    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'message' => 'Default contact updated successfully',
        ];
    }
}
