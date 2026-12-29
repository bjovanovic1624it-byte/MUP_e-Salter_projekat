<?php

namespace App\Http\Requests\Concerns;

trait ParsesApiApplicantData
{
    /**
     * Decode applicant_data when a client sends it as a JSON string.
     */
    protected function prepareForValidation(): void
    {
        if (! $this->has('applicant_data')) {
            return;
        }

        $raw = $this->input('applicant_data');

        if (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $this->merge(['applicant_data' => $decoded]);
            }
        }
    }

    /**
     * @return array<string, string>
     */
    protected function commonValidationMessages(): array
    {
        return [
            'document_type_id.required' => 'Izaberite vrstu dokumenta.',
            'document_type_id.integer' => 'ID vrste dokumenta mora biti ceo broj.',
            'document_type_id.exists' => 'Izabrana vrsta dokumenta ne postoji.',
            'identity_method.in' => 'Način identifikacije mora biti password_otp, certificate ili api_token.',
            'status.required' => 'Status zahteva je obavezan.',
            'status.in' => 'Status zahteva nije validan.',
            'applicant_data.array' => 'Podaci podnosioca moraju biti prosleđeni kao JSON objekat.',
            'physical_visit_required.boolean' => 'Polje za fizički dolazak mora biti logička vrednost (true/false).',
        ];
    }
}
