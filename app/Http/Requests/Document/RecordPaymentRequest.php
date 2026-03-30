<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class RecordPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount' => 'required|numeric|min:0.01',
            'payment_date' => 'required|date',
            'payment_method_id' => 'nullable|exists:payment_methods,id',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'allocations' => 'nullable|array',
            'allocations.*.document_id' => 'required|integer|exists:documents,id',
            'allocations.*.amount' => 'required|numeric|min:0',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $allocations = $this->input('allocations');
            $totalAmount = $this->input('amount');

            if (is_array($allocations)) {
                $sum = array_reduce($allocations, function ($carry, $item) {
                    return $carry + ($item['amount'] ?? 0);
                }, 0);

                if (round($sum, 2) > round($totalAmount, 2)) {
                    $validator->errors()->add('allocations', 'The sum of allocations cannot exceed the total payment amount.');
                }
            }
        });
    }
}
