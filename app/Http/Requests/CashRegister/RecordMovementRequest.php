<?php

namespace App\Http\Requests\CashRegister;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RecordMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01',
            'type' => ['required', 'string', Rule::in(['deposit', 'withdrawal'])],
            'payment_method_id' => 'nullable|integer|exists:payment_methods,id',
            'notes' => 'nullable|string|max:1000',
        ];
    }
}
