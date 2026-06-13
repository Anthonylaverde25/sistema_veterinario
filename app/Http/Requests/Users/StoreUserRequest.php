<?php

namespace App\Http\Requests\Users;

use App\Domain\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        return [
            'role_id' => ['required', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'siglas' => ['nullable', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['nullable', 'string', Rule::in(UserStatus::cases())],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'observations' => ['nullable', 'string'],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'job_position_id' => ['required', 'integer', 'exists:job_positions,id'],
            'document_type' => ['required', 'string', Rule::in(['DNI', 'NIE', 'Pasaporte', 'RUT', 'Cédula'])],
            'document_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees', 'document_number')->where(function ($query) {
                    $activeCompanyId = auth()->user()->active_company_id ?? 1;

                    return $query->where('company_id', $activeCompanyId);
                }),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'role_id.required' => 'The role is required.',
            'role_id.exists' => 'The role does not exist.',
            'email.unique' => 'This email is already registered.',
            'siglas.regex' => 'Siglas must be exactly 3 uppercase letters.',
            'color.regex' => 'Color must be a valid hex color code.',
        ];
    }
}
