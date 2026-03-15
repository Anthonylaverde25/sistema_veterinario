<?php

namespace App\Http\Requests\InventoryStock;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInventoryStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'quantity_on_hand' => ['sometimes', 'numeric', 'min:0'],
            'quantity_reserved' => ['sometimes', 'numeric', 'min:0'],
            'last_count_at' => ['nullable', 'date'],
        ];
    }
}
