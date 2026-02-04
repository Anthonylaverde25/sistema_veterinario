<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseFormRequest extends FormRequest
{
    /**
     * Get the validated data with company_id automatically merged from authenticated user
     *
     * @return array
     */
    public function validatedWithCompany(): array
    {
        return array_merge(
            $this->validated(),
            ['company_id' => $this->user()->active_company_id]
        );
    }
}
