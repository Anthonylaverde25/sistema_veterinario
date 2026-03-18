<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'item_type' => 'nullable|string|in:product,service',
            'partner_id' => 'nullable|exists:partners,id',
            'issue_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'status_key' => 'nullable|string',
            'external_reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'number_series_id' => 'nullable|exists:number_series,id',
            'currency_id' => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0',
            'lines' => 'nullable|array|min:1',
            'lines.*.item_id' => 'nullable|exists:items,id',
            'lines.*.name' => 'required_with:lines|string',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required_with:lines|numeric|min:0.0001',
            'lines.*.unit_price' => 'required_with:lines|numeric|min:0',
            'lines.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_rates' => 'nullable|array',
            'lines.*.tax_rates.*' => 'exists:tax_rates,id',
        ];
    }
}
