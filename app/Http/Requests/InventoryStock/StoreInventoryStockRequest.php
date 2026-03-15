<?php

namespace App\Http\Requests\InventoryStock;

use Illuminate\Foundation\Http\FormRequest;

class StoreInventoryStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'store_id' => ['required', 'integer', 'exists:stores,id'],
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'quantity_on_hand' => ['numeric', 'min:0'],
            'quantity_reserved' => ['numeric', 'min:0'],
            'last_count_at' => ['nullable', 'date'],
        ];
    }
}
