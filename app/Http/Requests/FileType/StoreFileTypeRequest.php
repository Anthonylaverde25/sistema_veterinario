<?php

namespace App\Http\Requests\FileType;

use Illuminate\Foundation\Http\FormRequest;

class StoreFileTypeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ];
    }
}
