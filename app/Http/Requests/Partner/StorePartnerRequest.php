<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class StorePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => ['required', 'exists:companies,id'],
            'name' => ['required', 'string', 'max:255'],
            'comercial_name' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:20'],
            'cif' => ['nullable', 'string', 'max:20'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'currency_id' => ['nullable', 'exists:currencies,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'in:client,supplier,employee,client_supplier'],
            'role' => ['nullable', 'string', 'in:client,supplier,employee,client_supplier,prospect'],
            'type' => ['nullable', 'string', 'in:person,company,public_organization'],
            'address' => ['nullable', 'array'],
            'address.*.street' => ['nullable', 'string', 'max:255'],
            'address.*.city' => ['nullable', 'string', 'max:255'],
            'address.*.state' => ['nullable', 'string', 'max:255'],
            'address.*.postal_code' => ['nullable', 'string', 'max:20'],
            'address.*.country' => ['nullable', 'string', 'max:100'],
            'address.*.latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'address.*.longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'address.*.county' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'array'],
            'contact.*.email' => ['nullable', 'email', 'max:255'],
            'contact.*.phone' => ['nullable', 'string', 'max:50'],
            'contact.*.default' => ['nullable', 'boolean'],
            'bank_accounts' => ['nullable', 'array'],
            'bank_accounts.*.name' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_holder' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.swift' => ['nullable', 'string', 'max:50'],
            'bank_accounts.*.default' => ['nullable', 'boolean'],
            'sale_tax_ids' => ['nullable', 'array'],
            'sale_tax_ids.*' => ['integer', 'exists:tax_rates,id'],
            'purchase_tax_ids' => ['nullable', 'array'],
            'purchase_tax_ids.*' => ['integer', 'exists:tax_rates,id'],
            'credit_available' => ['nullable', 'boolean'],
            'grouped_billing' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'company_id' => auth()->user()->active_company_id,
        ]);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        $validated['company_id'] = auth()->user()->active_company_id;

        return $validated;
    }
}
