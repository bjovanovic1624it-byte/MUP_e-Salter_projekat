<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequestUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'applicant_data' => ['nullable', 'json'],
            'status' => ['nullable', 'string', 'in:draft,submitted'],
            'locale' => ['nullable', 'string', 'max:10'],
        ];
    }
}
