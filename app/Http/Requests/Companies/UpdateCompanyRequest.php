<?php

namespace App\Http\Requests\Companies;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = $this->route('id');

        return [
            'name' => ['required', 'string', 'max:255'],
            'cif' => ['required', 'string', 'max:50', 'unique:companies,cif,' . $companyId],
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
