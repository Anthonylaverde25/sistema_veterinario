<?php

namespace App\Http\Requests\Document;

use Illuminate\Foundation\Http\FormRequest;

class RectifyDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'number_series_id' => 'required|exists:number_series,id',
            'reason_id' => 'required|exists:cancellation_reasons,id',
            'user_note' => 'nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'number_series_id.required' => 'La serie de numeración es obligatoria',
            'number_series_id.exists' => 'La serie de numeración no existe',
            'reason_id.required' => 'La razón de la rectificación es obligatoria',
            'reason_id.exists' => 'La razón de la rectificación no existe',
            'user_note.string' => 'La nota debe ser una cadena de texto',
            'user_note.max' => 'La nota no puede exceder los 255 caracteres',
        ];
    }
}
