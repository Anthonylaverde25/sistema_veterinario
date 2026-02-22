<?php

namespace App\Http\Requests\StockMovement;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Domain\Enums\StockMovementType;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_id' => 'required|integer|exists:items,id',
            'source_store_id' => 'nullable|integer|exists:stores,id',
            'destination_store_id' => 'nullable|integer|exists:stores,id',
            'quantity' => 'required|numeric|min:0.0001',
            'type' => ['required', Rule::enum(StockMovementType::class)],
            'reason' => 'required|string|max:100',
            'reference' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
