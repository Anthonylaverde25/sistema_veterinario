<?php

namespace App\Http\Requests\Companies;

use Illuminate\Foundation\Http\FormRequest;

class StoreCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('website') && $this->website && !preg_match('/^https?:\/\//', $this->website)) {
            $this->merge([
                'website' => 'https://' . $this->website,
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:50', 'unique:companies,cif'],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'brand_color' => ['nullable', 'string', 'max:7', 'regex:/^#([a-f0-9]{6}|[a-f0-9]{3})$/i'],

            // Addresses array validation
            'addresses' => ['nullable', 'array'],
            'addresses.*.street' => ['required', 'string', 'max:150'],
            'addresses.*.street_2' => ['nullable', 'string', 'max:150'],
            'addresses.*.city' => ['nullable', 'string', 'max:100'],
            'addresses.*.state' => ['nullable', 'string', 'max:100'],
            'addresses.*.postal_code' => ['nullable', 'string', 'max:20'],
            'addresses.*.country' => ['nullable', 'string', 'max:100'],

            // Contacts array validation
            'contacts' => ['nullable', 'array'],
            'contacts.*.email' => ['required', 'email', 'max:255'],
            'contacts.*.phone' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The company name is required.',
            'cif.required' => 'The CIF is required.',
            'cif.unique' => 'This CIF is already registered.',
            'addresses.*.street.required' => 'The street field is required for each address.',
            'contacts.*.email.required' => 'The email field is required for each contact.',
            'contacts.*.email.email' => 'Please provide a valid email address.',
        ];
    }
}
