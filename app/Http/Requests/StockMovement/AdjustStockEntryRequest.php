<?php

namespace App\Http\Requests\StockMovement;

use Illuminate\Foundation\Http\FormRequest;

class AdjustStockEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => 'required|integer|exists:items,id',
            'destination_store_id' => 'required|integer|exists:stores,id',
            'quantity' => 'required|numeric|min:0.0001',
            'reason' => 'nullable|string|max:100',
            'reference' => 'nullable|string|max:150',
            'notes' => 'nullable|string|max:500',
            'client_timestamp' => 'required|date',
        ];
    }
}
