<?php

namespace App\Http\Requests\PaymentMethods;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePaymentMethodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            'type' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:500',
            'details' => 'nullable|array',
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es requerido',
            'name.string' => 'El nombre debe ser un texto',
            'name.max' => 'El nombre no puede exceder 255 caracteres',
            'type.required' => 'El tipo es requerido',
            'type.string' => 'El tipo debe ser un texto',
            'type.max' => 'El tipo no puede exceder 255 caracteres',
            'description.string' => 'La descripción debe ser un texto',
            'description.max' => 'La descripción no puede exceder 500 caracteres',
            'details.array' => 'Los detalles deben ser un arreglo',
            'is_active.boolean' => 'El estado activo debe ser verdadero o falso',
        ];
    }
}
