<?php

namespace App\Http\Requests\Api;

use App\Http\Requests\Concerns\ParsesApiApplicantData;
use App\Models\ApplicationRequest;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicationRequestApiRequest extends FormRequest
{
    use ParsesApiApplicantData;

    public function authorize(): bool
    {
        $applicationRequest = $this->route('application_request');

        if (! $applicationRequest instanceof ApplicationRequest) {
            return false;
        }

        return (int) $applicationRequest->user_id === (int) $this->user()?->id;
    }

    protected function failedAuthorization(): void
    {
        throw new AuthorizationException('Nemate dozvolu za izmenu ovog zahteva.');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'document_type_id' => ['sometimes', 'required', 'integer', 'exists:document_types,id'],
            'identity_method' => ['sometimes', 'nullable', 'string', 'in:password_otp,certificate', 'max:30'],
            'locale' => ['sometimes', 'nullable', 'string', 'max:10'],
            'status' => ['sometimes', 'required', 'string', 'in:draft,submitted,scheduled,paid,completed,rejected'],
            'applicant_data' => ['sometimes', 'nullable', 'array'],
            'physical_visit_required' => ['sometimes', 'boolean'],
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
