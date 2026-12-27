<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadedDocumentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_request_id' => ['required', 'integer', 'exists:application_requests,id'],
            'required_document_id' => ['nullable', 'integer', 'exists:required_documents,id'],
            'document_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'original_name' => ['nullable', 'string', 'max:255'],
            'mime_type' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'string', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'application_request_id.required' => __('Izaberite zahtev za koji prilažete dokument.'),
            'application_request_id.exists' => __('Izabrani zahtev ne postoji.'),
            'document_file.file' => __('Otpremljeni fajl nije ispravan.'),
            'document_file.mimes' => __('Nepodržan format fajla. Dozvoljeni formati su PDF, JPG i PNG.'),
            'document_file.max' => __('Veličina fajla ne sme biti veća od 5 MB.'),
        ];
    }
}
