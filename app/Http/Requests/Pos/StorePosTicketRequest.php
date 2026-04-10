<?php

namespace App\Http\Requests\Pos;

use Illuminate\Foundation\Http\FormRequest;

class StorePosTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'items' => 'required|array|min:1',
            'items.*.item_id' => 'required|integer|exists:items,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'payment_method_id' => 'required|integer|exists:payment_methods,id',
            'notes' => 'nullable|string|max:500',
            'number_series_id' => 'nullable|integer',
            'document_type_code' => 'nullable|string',
            'partner_id' => 'nullable|integer|exists:partners,id',
        ];
    }
}
