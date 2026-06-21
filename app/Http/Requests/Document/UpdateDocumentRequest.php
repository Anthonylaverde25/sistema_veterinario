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
        $statusKey = $this->input('status_key');
        $issueDate = $this->input('issue_date');

        // Resolve document ID if needed to look up database values
        $documentRoute = $this->route('document') ?? $this->route('id');
        $documentId = $documentRoute instanceof \Illuminate\Database\Eloquent\Model
            ? $documentRoute->getKey()
            : $documentRoute;

        if ($documentId) {
            // Retrieve database record to fill missing fields in request
            $dbRecord = \DB::table('documents')
                ->leftJoin('document_statuses', 'documents.document_status_id', '=', 'document_statuses.id')
                ->where('documents.id', $documentId)
                ->select('documents.issue_date', 'documents.due_date', 'document_statuses.key as status_key')
                ->first();
            if ($dbRecord) {
                if ($statusKey === null) {
                    $statusKey = $dbRecord->status_key;
                }
                if ($issueDate === null) {
                    $issueDate = $dbRecord->issue_date;
                }
                if (! $this->has('due_date') && $dbRecord->due_date !== null) {
                    $this->merge(['due_date' => $dbRecord->due_date]);
                }
            }
        }

        $dueDateRule = 'nullable|date';
        // Enforce that the due date cannot be earlier than the issue date for non-draft documents
        if ($statusKey !== 'draft' && $issueDate) {
            $dueDateRule .= '|after_or_equal:'.$issueDate;
        }

        return [
            'item_type' => 'nullable|string|in:product,service',
            'partner_id' => 'nullable|exists:partners,id',
            'issue_date' => 'nullable|date',
            'due_date' => $dueDateRule,
            'status_key' => 'nullable|string',
            'external_reference' => 'nullable|string',
            'notes' => 'nullable|string',
            'number_series_id' => 'nullable|exists:number_series,id',
            'currency_id' => 'nullable|exists:currencies,id',
            'exchange_rate' => 'nullable|numeric|min:0',
            'lines' => 'nullable|array|min:1',
            'lines.*.item_id' => 'nullable|exists:items,id',
            'lines.*.store_id' => 'nullable|integer|exists:stores,id',
            'lines.*.batch_id' => 'nullable|integer|exists:batches,id',
            'lines.*.supplier_batch_number' => 'nullable|string|max:100',
            'lines.*.manufactured_date' => 'nullable|date',
            'lines.*.expiry_date' => 'nullable|date',
            'lines.*.name' => 'required_with:lines|string',
            'lines.*.description' => 'nullable|string',
            'lines.*.quantity' => 'required_with:lines|numeric|min:0.0001',
            'lines.*.unit_price' => 'required_with:lines|numeric|min:0',
            'lines.*.discount_percentage' => 'nullable|numeric|min:0|max:100',
            'lines.*.tax_rates' => 'nullable|array',
            'lines.*.tax_rates.*' => 'exists:tax_rates,id',
            'lines.*.serial_numbers' => 'nullable|array',
            'lines.*.serial_numbers.*' => 'string',
        ];
    }
}
