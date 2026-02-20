<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'sku' => ['sometimes', 'string', 'max:100'],
            'name' => ['sometimes', 'string', 'max:255'],
            'unit_id' => ['sometimes', 'integer', 'exists:units,id'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'family_id' => ['nullable', 'integer', 'exists:families,id'],
            'sale_price' => ['sometimes', 'numeric', 'min:0'],
            'purchase_price' => ['sometimes', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
            'attributes' => ['nullable', 'array'],
            'tax_rate_ids' => ['nullable', 'array'],
            'tax_rate_ids.*' => ['integer', 'exists:tax_rates,id'],
            'physical_profile' => ['nullable', 'array'],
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
            'service_profile' => ['nullable', 'array'],
            'service_profile.estimated_time' => ['nullable', 'integer', 'min:0'],
            'service_profile.req_scheduling' => ['boolean'],
        ];
    }
}
