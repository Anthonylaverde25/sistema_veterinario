<?php

namespace App\Http\Requests\Item;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UpdateItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $physicalProfile = $this->input('physical_profile', []);
        $serviceProfile = $this->input('service_profile', []);

        if (array_key_exists('is_inventoriable', $physicalProfile)) {
            $physicalProfile['is_inventoriable'] = filter_var(
                $physicalProfile['is_inventoriable'],
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
        }

        if (array_key_exists('req_scheduling', $serviceProfile)) {
            $serviceProfile['req_scheduling'] = filter_var(
                $serviceProfile['req_scheduling'],
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
        }

        $this->merge([
            'is_active' => $this->has('is_active')
                ? filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : $this->input('is_active'),
            'physical_profile' => $physicalProfile,
            'service_profile' => $serviceProfile,
        ]);
    }

    public function rules(): array
    {
        $companyId = Auth::user()->active_company_id;
        $itemId = (int) $this->route('id');

        return [
            'sku' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('items', 'sku')
                    ->ignore($itemId)
                    ->where(fn($q) => $q->where('company_id', $companyId)),
            ],
            'name' => ['sometimes', 'string', 'max:255'],
            'image' => ['sometimes', 'nullable', 'image', 'max:5120'],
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
