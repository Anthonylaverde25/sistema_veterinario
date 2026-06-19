<?php

namespace App\Http\Requests\Batch;

use App\Domain\Entities\Batch\DTOs\UpdateBatchData;
use Illuminate\Foundation\Http\FormRequest;

class UpdateBatchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'supplier_batch_number' => ['nullable', 'string', 'max:255'],
            'manufactured_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date', 'after_or_equal:manufactured_date'],
            'status' => ['required', 'string', 'in:active,quarantine,expired'],
        ];
    }

    public function toDto(): UpdateBatchData
    {
        return new UpdateBatchData(
            supplier_batch_number: $this->input('supplier_batch_number'),
            manufactured_date: $this->input('manufactured_date'),
            expiry_date: $this->input('expiry_date'),
            status: $this->input('status')
        );
    }
}
