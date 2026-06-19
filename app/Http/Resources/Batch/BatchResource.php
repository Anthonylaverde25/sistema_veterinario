<?php

namespace App\Http\Resources\Batch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BatchResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \App\Domain\Entities\Batch\Batch $batch */
        $batch = $this->resource;

        return [
            'id' => $batch->id,
            'item_id' => $batch->item_id,
            'internal_batch_number' => $batch->internal_batch_number,
            'supplier_batch_number' => $batch->supplier_batch_number,
            'partner_id' => $batch->partner_id,
            'manufactured_date' => $batch->manufactured_date,
            'expiry_date' => $batch->expiry_date,
            'status' => $batch->status,
            'attributes' => $batch->attributes,
            'created_at' => $batch->created_at,
            'updated_at' => $batch->updated_at,
            'item_name' => $batch->item_name,
            'item_sku' => $batch->item_sku,
            'current_stock' => $batch->current_stock,
            'partner_name' => $batch->partner_name,
            'item_procurement_type' => $batch->item_procurement_type,
        ];
    }
}
