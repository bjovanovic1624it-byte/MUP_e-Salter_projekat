<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OtpStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'digits:6'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Unesite jednokratni SMS PIN kod.',
            'code.digits' => 'SMS PIN kod mora sadržati tačno 6 cifara.',
        ];
    }
}
