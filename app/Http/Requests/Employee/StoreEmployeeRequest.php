<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = auth()->user()->active_company_id;

        return [
            'company_id' => ['required', 'exists:companies,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'job_position_id' => [
                'nullable',
                Rule::exists('job_positions', 'id')->where(function ($query) {
                    return $query->where('department_id', $this->input('department_id'));
                }),
            ],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'document_type' => ['required', 'string', 'max:50'],
            'document_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('employees')->where(function ($query) use ($companyId) {
                    return $query->where('company_id', $companyId)->whereNull('deleted_at');
                }),
            ],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'max:50'],
            'hire_date' => ['required', 'date'],
            'termination_date' => ['nullable', 'date', 'after_or_equal:hire_date'],
            'status' => ['nullable', 'string', 'in:active,inactive,on_leave,terminated'],
            'address' => ['nullable', 'array'],
            'address.*.street' => ['nullable', 'string', 'max:255'],
            'address.*.city' => ['nullable', 'string', 'max:255'],
            'address.*.state' => ['nullable', 'string', 'max:255'],
            'address.*.postal_code' => ['nullable', 'string', 'max:20'],
            'address.*.country' => ['nullable', 'string', 'max:100'],
            'address.*.latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'address.*.longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'address.*.county' => ['nullable', 'string', 'max:255'],
            'contact' => ['nullable', 'array'],
            'contact.*.email' => ['nullable', 'email', 'max:255'],
            'contact.*.phone' => ['nullable', 'string', 'max:50'],
            'contact.*.default' => ['nullable', 'boolean'],
            'bank_accounts' => ['nullable', 'array'],
            'bank_accounts.*.name' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_holder' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.account_number' => ['nullable', 'string', 'max:255'],
            'bank_accounts.*.swift' => ['nullable', 'string', 'max:50'],
            'bank_accounts.*.default' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $companyId = auth()->user()->active_company_id;
        $departmentId = $this->input('department_id');

        if (empty($departmentId)) {
            $generalDept = \App\Models\Department::where('company_id', $companyId)
                ->where('code', 'GEN')
                ->first();

            if ($generalDept) {
                $departmentId = $generalDept->id;
            }
        }

        $this->merge([
            'company_id' => $companyId,
            'department_id' => $departmentId,
        ]);
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        $validated['company_id'] = auth()->user()->active_company_id;

        return $validated;
    }
}
