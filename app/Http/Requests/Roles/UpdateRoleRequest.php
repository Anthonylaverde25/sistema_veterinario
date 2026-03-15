<?php

namespace App\Http\Requests\Roles;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        // The route parameter is 'id' (customized via ->parameters(['roles' => 'id']))
        $roleId = $this->route('id');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('roles', 'code')->ignore($roleId),
            ],
            'description' => ['sometimes', 'required', 'string', 'max:500'],
            'active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'This role code is already in use.',
            'name.required' => 'The role name is required.',
            'code.required' => 'The role code is required.',
        ];
    }
}
