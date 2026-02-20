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
        $companyId = Auth::user()->active_company_id;

        return [
            'sku' => [
                'required',
                'string',
                'max:100',
                Rule::unique('items', 'sku')->where(fn($q) => $q->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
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
            'company_id' => Auth::user()->active_company_id,
            'is_active' => $this->has('is_active')
                ? filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : $this->input('is_active'),
            'physical_profile' => $physicalProfile,
            'service_profile' => $serviceProfile,
        ]);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        $validated['company_id'] = Auth::user()->active_company_id;
        return $validated;
    }
}
