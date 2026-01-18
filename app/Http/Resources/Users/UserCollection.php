<?php

namespace App\Http\Resources\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => UserResource::collection($this->collection),
            'meta' => [
                'total' => $this->resource->total() ?? $this->collection->count(),
                'per_page' => $this->resource->perPage() ?? 15,
                'current_page' => $this->resource->currentPage() ?? 1,
                'last_page' => $this->resource->lastPage() ?? 1,
                'from' => $this->resource->firstItem() ?? 1,
                'to' => $this->resource->lastItem() ?? $this->collection->count(),
            ],
            'links' => [
                'first' => $this->resource->url(1) ?? null,
                'last' => $this->resource->url($this->resource->lastPage() ?? 1) ?? null,
                'prev' => $this->resource->previousPageUrl(),
                'next' => $this->resource->nextPageUrl(),
            ],
        ];
    }
}
