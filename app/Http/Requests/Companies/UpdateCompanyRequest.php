<?php

namespace App\Http\Requests\Companies;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCompanyRequest extends FormRequest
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
        $companyId = (int) $this->route('id');


        return [
            'name' => ['required', 'string', 'max:255'],
            'cif' => [
                'required',
                'string',
                'max:50',
                Rule::unique('companies', 'cif')->ignore($companyId)
            ],
            'website' => ['nullable', 'string', 'url', 'max:255'],
            'brand_color' => ['nullable', 'string', 'max:7', 'regex:/^#([a-f0-9]{6}|[a-f0-9]{3})$/i'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The company name is required.',
            'cif.required' => 'The CIF is required.',
            'cif.unique' => 'This CIF is already registered.',
        ];
    }
}
