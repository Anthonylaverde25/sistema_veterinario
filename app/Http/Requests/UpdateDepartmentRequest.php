<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDepartmentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'manager_id' => ['nullable', 'exists:users,id'],
            'parent_id' => ['nullable', 'exists:departments,id'],
            'is_active' => ['boolean'],
            'user_ids' => ['nullable', 'array'],
            'user_ids.*' => ['exists:users,id'],
        ];
    }

    public function toDto(): \App\Domain\Entities\Department\UpdateDepartmentData
    {
        return new \App\Domain\Entities\Department\UpdateDepartmentData(
            name: $this->input('name'),
            code: $this->input('code'),
            description: $this->input('description'),
            managerId: $this->input('manager_id'),
            parentId: $this->input('parent_id'),
            isActive: $this->input('is_active'),
            userIds: $this->input('user_ids')
        );
    }
}
