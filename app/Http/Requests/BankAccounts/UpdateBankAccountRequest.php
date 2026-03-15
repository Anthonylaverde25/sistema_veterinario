<?php

namespace App\Http\Requests\BankAccounts;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBankAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        // The route parameter is 'id'
        $bankAccountId = $this->route('id');

        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'account_holder' => ['sometimes', 'required', 'string', 'max:255'],
            'account_number' => [
                'sometimes',
                'required',
                'string',
                'max:100',
                Rule::unique('bank_accounts', 'account_number')->ignore($bankAccountId),
            ],
            'swift' => ['sometimes', 'nullable', 'string', 'max:11'],
        ];
    }

    public function messages(): array
    {
        return [
            'account_number.unique' => 'This account number is already in use.',
            'name.required' => 'The bank account name is required.',
            'account_holder.required' => 'The account holder is required.',
            'account_number.required' => 'The account number is required.',
        ];
    }
}
