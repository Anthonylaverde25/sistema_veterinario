<?php

namespace App\Http\Requests\File;

use App\Application\File\Support\FileableTypeResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreFileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'fileable_type' => $this->route('fileable_type'),
            'fileable_id' => $this->route('fileable_id'),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png|max:10240',
            'file_type_id' => 'nullable|exists:file_types,id',
            'fileable_type' => ['required', 'string', Rule::in(FileableTypeResolver::allowedTypes())],
            'fileable_id' => 'required|integer',
        ];
    }
}
