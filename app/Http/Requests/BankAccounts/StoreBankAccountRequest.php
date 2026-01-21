<?php

namespace App\Http\Requests\BankAccounts;

use Illuminate\Foundation\Http\FormRequest;

class StoreBankAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your authorization logic here
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'account_holder' => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:100', 'unique:bank_accounts,account_number'],
            'swift' => ['nullable', 'string', 'max:11'],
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
