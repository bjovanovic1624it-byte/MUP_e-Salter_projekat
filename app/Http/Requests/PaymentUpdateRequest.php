<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'method' => ['required', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:30'],
            'provider_reference' => ['nullable', 'string', 'max:150'],
            'paid_at' => ['nullable'],
        ];
    }
}
