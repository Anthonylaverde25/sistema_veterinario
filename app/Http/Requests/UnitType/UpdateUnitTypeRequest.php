<?php

namespace App\Http\Requests\UnitType;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUnitTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255', 'unique:unit_types,name,' . $this->route('id')],
            'description' => ['nullable', 'string'],
            'is_active' => ['boolean'],
        ];
    }
}
