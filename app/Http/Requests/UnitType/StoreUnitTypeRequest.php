<?php

namespace App\Http\Requests\UnitType;

use Illuminate\Foundation\Http\FormRequest;

class StoreUnitTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'unique:unit_types,name'],
            'applicability' => ['required', 'in:physical,service,both'],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }

    public function validated($key = null, $default = null): array
    {
        $data = parent::validated($key, $default);
        $data['company_id'] = \Illuminate\Support\Facades\Auth::user()->active_company_id;

        return $data;
    }
}
