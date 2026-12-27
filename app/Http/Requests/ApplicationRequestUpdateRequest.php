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
            'status' => ['nullable', 'string', 'max:30'],
            'locale' => ['nullable', 'string', 'max:10'],
        ];
    }
}
