<?php

namespace App\Http\Requests\Item;

use App\Application\Item\Validation\UniqueTaxTypePerItemValidator;
use App\Models\Category;
use App\Models\Partner;
use Illuminate\Contracts\Validation\Validator;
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
                Rule::unique('items', 'sku')->where(fn ($q) => $q->where('company_id', $companyId)),
            ],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:5120'],
            'type' => ['required', 'string', 'in:physical,service'],
            'unit_id' => ['required', 'integer', 'exists:units,id'],
            // Initial Stock (Optional)
            'store_id' => ['nullable', 'integer', 'exists:stores,id'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'subcategory_id' => ['nullable', 'integer', 'exists:categories,id'],
            'partner_ids' => ['nullable', 'array'],
            'partner_ids.*' => [
                'integer',
                Rule::exists('partners', 'id')->where(fn ($q) => $q->where('company_id', $companyId)),
            ],
            'family_id' => ['nullable', 'integer', 'exists:families,id'],
            'sale_price' => ['numeric', 'min:0'],
            'purchase_price' => ['numeric', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'attributes' => ['nullable', 'array'],
            'tax_rate_ids' => ['nullable', 'array'],
            'tax_rate_ids.*' => [
                'integer',
                'distinct',
                Rule::exists('tax_rates', 'id')->where(fn ($q) => $q->where('company_id', $companyId)),
            ],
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
            'physical_profile.has_batches' => ['boolean'],
            'physical_profile.has_serials' => ['boolean'],
            'physical_profile.stock_min' => ['nullable', 'numeric', 'min:0'],
            'physical_profile.has_stock_alert' => ['boolean'],
            'physical_profile.procurement_type' => ['nullable', 'string', Rule::in(['buy', 'make'])],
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

        if (array_key_exists('has_batches', $physicalProfile)) {
            $physicalProfile['has_batches'] = filter_var(
                $physicalProfile['has_batches'],
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
        }

        if (array_key_exists('has_serials', $physicalProfile)) {
            $physicalProfile['has_serials'] = filter_var(
                $physicalProfile['has_serials'],
                FILTER_VALIDATE_BOOLEAN,
                FILTER_NULL_ON_FAILURE
            );
        }

        if (array_key_exists('has_stock_alert', $physicalProfile)) {
            $physicalProfile['has_stock_alert'] = filter_var(
                $physicalProfile['has_stock_alert'],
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
            '_parent_category_id' => $this->input('category_id'),
            'category_id' => $this->input('subcategory_id', $this->input('category_id')),
            'is_active' => $this->has('is_active')
                ? filter_var($this->input('is_active'), FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE)
                : $this->input('is_active'),
            'physical_profile' => $physicalProfile,
            'service_profile' => $serviceProfile,
        ]);
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $taxRateIds = $this->input('tax_rate_ids');
            $categoryId = $this->input('_parent_category_id');
            $subcategoryId = $this->input('subcategory_id');

            if ($categoryId && $subcategoryId) {
                $subcategory = Category::query()->find($subcategoryId);

                if (! $subcategory || (int) $subcategory->parent_id !== (int) $categoryId) {
                    $validator->errors()->add(
                        'subcategory_id',
                        'La subcategoría seleccionada no pertenece a la categoría indicada.'
                    );
                }
            }

            if (! is_array($taxRateIds) || empty($taxRateIds)) {
                // Continue to partner validation even without taxes
            } else {
                $validatorService = app(UniqueTaxTypePerItemValidator::class);
                $duplicatedCodes = $validatorService->getDuplicatedTaxTypeCodes($taxRateIds);

                if (! empty($duplicatedCodes)) {
                    $validator->errors()->add(
                        'tax_rate_ids',
                        $validatorService->message($duplicatedCodes)
                    );
                }
            }

            $partnerIds = $this->input('partner_ids', []);

            if (is_array($partnerIds) && ! empty($partnerIds)) {
                foreach ($partnerIds as $pId) {
                    $isValidSupplier = Partner::query()
                        ->forActiveCompany()
                        ->whereKey($pId)
                        ->whereHas('roles', fn ($q) => $q
                            ->whereIn('role', ['supplier', 'provider'])
                            ->where('status', 'active'))
                        ->exists();

                    if (! $isValidSupplier) {
                        $validator->errors()->add(
                            'partner_ids',
                            "El partner (ID: {$pId}) no es un proveedor activo."
                        );
                    }
                }
            }
        });
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        $validated['company_id'] = Auth::user()->active_company_id;

        return $validated;
    }
}
