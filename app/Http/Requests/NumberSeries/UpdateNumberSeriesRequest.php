<?php

namespace App\Http\Requests\NumberSeries;

use Illuminate\Foundation\Http\FormRequest;

class UpdateNumberSeriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'document_type_id' => 'sometimes|integer|exists:document_types,id',
            'serie' => 'sometimes|string|max:50',
            'year' => 'sometimes|integer|min:1900|max:2100',
            'current_number' => 'sometimes|integer|min:0',
            'terms' => 'nullable|string|max:1000',
        ];
    }
}
