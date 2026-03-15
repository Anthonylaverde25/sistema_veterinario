<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_type_code' => 'required|string|exists:document_types,code',
            'item_type' => 'nullable|string|in:product,service',
            'partner_id' => 'required|exists:partners,id',
            'number_series_id' => 'nullable|exists:number_series,id',
            'issue_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:issue_date',
            'number' => 'nullable|string',
            'external_reference' => 'nullable|string',
            'status_key' => 'nullable|string', // Validated in business logic / repository depending on document_type
            'notes' => 'nullable|string',
            'lines' => 'required|array|min:1',
            'lines.*.item_id' => 'nullable|exists:items,id',
            'lines.*.name' => 'required|string',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|numeric|min:0.0001',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_rates' => 'nullable|array',
            'lines.*.tax_rates.*' => 'exists:tax_rates,id',
            'lines.*.source_document_id' => 'nullable|exists:documents,id',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'exists:documents,id',
        ];
    }
}
