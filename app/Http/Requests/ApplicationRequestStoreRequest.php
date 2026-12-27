<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ApplicationRequestStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'document_type_id' => ['required', 'integer', 'exists:document_types,id'],
            'identity_method' => ['nullable', 'string', 'max:30'],
            'locale' => ['nullable', 'string', 'max:10'],
            'applicant_data' => ['nullable', 'json'],
            'status' => ['nullable', 'string', 'in:draft,submitted,scheduled,paid,completed,rejected'],
            'physical_visit_required' => ['nullable', 'boolean'],
            'simulate_mup_error' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'document_type_id.required' => __('Izaberite vrstu dokumenta.'),
            'document_type_id.exists' => __('Izabrana vrsta dokumenta ne postoji.'),
            'applicant_data.json' => __('Podaci podnosioca moraju biti u ispravnom JSON formatu.'),
        ];
    }
}
