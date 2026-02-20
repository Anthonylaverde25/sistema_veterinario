<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class StoreItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => ['required', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:physical,service'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            // Initial Stock (Optional)
            'store_id' => ['nullable', 'integer', 'exists:stores,id'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'family_id' => ['nullable', 'integer', 'exists:families,id'],
            'sale_price' => ['numeric', 'min:0'],
            'purchase_price' => ['numeric', 'min:0'],
            'is_active' => ['boolean'],
            'attributes' => ['nullable', 'array'],
            'tax_rate_ids' => ['nullable', 'array'],
            'tax_rate_ids.*' => ['integer', 'exists:tax_rates,id'],
            // Physical Profile
            'physical_profile' => ['nullable', 'array', 'required_if:type,physical'],
            'physical_profile.barcode' => ['nullable', 'string', 'max:255'],
            'physical_profile.weight' => ['nullable', 'numeric', 'min:0'],
            'physical_profile.dimension_length' => ['nullable', 'numeric', 'min:0'],
            'physical_profile.dimension_width' => ['nullable', 'numeric', 'min:0'],
            'physical_profile.dimension_height' => ['nullable', 'numeric', 'min:0'],
            'physical_profile.dimension_unit' => [
                'nullable',
                'string',
                Rule::in(['mm', 'cm', 'm', 'in', 'ft']),
                'required_with:physical_profile.dimension_length,physical_profile.dimension_width,physical_profile.dimension_height',
            ],
            'physical_profile.is_inventoriable' => ['boolean'],
            // Service Profile
            'service_profile' => ['nullable', 'array', 'required_if:type,service'],
            'service_profile.estimated_time' => ['nullable', 'integer', 'min:0'],
            'service_profile.req_scheduling' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['company_id' => Auth::user()->active_company_id]);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        $validated['company_id'] = Auth::user()->active_company_id;
        return $validated;
    }
}
