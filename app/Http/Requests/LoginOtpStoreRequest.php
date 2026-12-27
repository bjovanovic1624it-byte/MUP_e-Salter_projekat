<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ParsesDmyDates;
use Illuminate\Foundation\Http\FormRequest;

class LoginOtpStoreRequest extends FormRequest
{
    use ParsesDmyDates;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeDmyDateField('expires_at');
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'code_hash' => ['required', 'string', 'max:255'],
            'expires_at' => ['required', 'date'],
        ];
    }
}
