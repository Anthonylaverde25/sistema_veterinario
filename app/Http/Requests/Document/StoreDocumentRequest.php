<?php

namespace App\Http\Requests\Document;

use App\Enums\DocumentTypeCode;
use Illuminate\Foundation\Http\FormRequest;

class StoreDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $statusKey = $this->input('status_key');
        $dueDateRule = 'nullable|date';

        // Enforce that the due date cannot be earlier than the issue date for non-draft documents
        if ($statusKey !== 'draft') {
            $dueDateRule .= '|after_or_equal:issue_date';
        }

        return [
            'document_type_code' => 'required|string|exists:document_types,code',
            'item_type' => 'nullable|string|in:product,service',
            'partner_id' => 'required|exists:partners,id',
            'number_series_id' => 'nullable|exists:number_series,id',
            'issue_date' => 'required|date',
            'due_date' => $dueDateRule,
            'number' => 'nullable|string',
            'external_reference' => 'nullable|string',
            'status_key' => 'nullable|string', // Validated in business logic / repository depending on document_type
            'notes' => 'nullable|string',
            'meta' => 'nullable|array',
            'lines' => 'required|array|min:1',
            'lines.*.item_id' => 'nullable|exists:items,id',
            'lines.*.store_id' => 'nullable|integer|exists:stores,id',
            'lines.*.batch_id' => 'nullable|integer|exists:batches,id',
            'lines.*.supplier_batch_number' => 'nullable|string|max:100',
            'lines.*.manufactured_date' => 'nullable|date',
            'lines.*.expiry_date' => 'nullable|date',
            'lines.*.name' => 'required|string',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required|numeric|min:0.0001',
            'lines.*.unit_price' => 'required|numeric|min:0',
            'lines.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_rates' => 'nullable|array',
            'lines.*.tax_rates.*' => 'exists:tax_rates,id',
            'lines.*.source_document_id' => 'nullable|exists:documents,id',
            'lines.*.serial_numbers' => 'nullable|array',
            'lines.*.serial_numbers.*' => 'string',
            'parent_ids' => 'nullable|array',
            'parent_ids.*' => 'exists:documents,id',
            'reason_id' => 'nullable|exists:cancellation_reasons,id,',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $typeCode = $this->input('document_type_code');
            if (in_array($typeCode, [DocumentTypeCode::CREDIT_NOTE->value, DocumentTypeCode::PURCHASE_CREDIT_NOTE->value], true)) {
                $validator->errors()->add(
                    'document_type_code',
                    'No se pueden crear ni duplicar facturas rectificativas o notas de crédito directamente.'
                );
            }
        });
    }
}
