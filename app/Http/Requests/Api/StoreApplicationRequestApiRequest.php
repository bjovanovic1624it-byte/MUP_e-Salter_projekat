<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\ParsesApiApplicantData;
use Illuminate\Foundation\Http\FormRequest;

class StoreApplicationRequestApiRequest extends FormRequest
{
    use ParsesApiApplicantData;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'document_type_id' => ['required', 'integer', 'exists:document_types,id'],
            'identity_method' => ['nullable', 'string', 'in:password_otp,certificate', 'max:30'],
            'locale' => ['nullable', 'string', 'max:10'],
            'status' => ['nullable', 'string', 'in:draft,submitted,scheduled,paid,completed,rejected'],
            'applicant_data' => ['nullable', 'array'],
            'physical_visit_required' => ['nullable', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->commonValidationMessages();
    }
}
