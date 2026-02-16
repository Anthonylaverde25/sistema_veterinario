<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'comercial_name' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:50'],
            'cif' => ['nullable', 'string', 'max:20'],
            'payment_method_id' => ['nullable', 'exists:payment_methods,id'],
            'currency_id' => ['nullable', 'exists:currencies,id'],
            'roles' => ['nullable', 'array'],
            'roles.*' => ['string', 'in:client,supplier,employee'],
            'type' => ['nullable', 'string', 'in:person,company,public_organization'],
            'bank_accounts' => ['nullable', 'array'],
            'bank_accounts.*.name' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_holder' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.swift' => ['nullable', 'string', 'max:50'],
            'bank_accounts.*.default' => ['nullable', 'boolean'],
            'bank_accounts.*.id' => ['nullable', 'integer'], // To identify existing accounts
            'sale_tax_ids' => ['nullable', 'array'],
            'sale_tax_ids.*' => ['integer', 'exists:tax_rates,id'],
            'purchase_tax_ids' => ['nullable', 'array'],
            'purchase_tax_ids.*' => ['integer', 'exists:tax_rates,id'],
            'credit_available' => ['nullable', 'boolean'],
            'grouped_billing' => ['nullable', 'boolean'],
        ];
    }
}
