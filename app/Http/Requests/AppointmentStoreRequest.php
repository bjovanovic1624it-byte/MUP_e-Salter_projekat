<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ParsesDmyDates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentStoreRequest extends FormRequest
{
    use ParsesDmyDates;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizeDmyDateField('appointment_at');
    }

    public function rules(): array
    {
        return [
            'application_request_id' => ['required', 'integer', 'exists:application_requests,id', 'unique:appointments,application_request_id'],
            'police_station_id' => ['required', 'integer', 'exists:police_stations,id'],
            'appointment_at' => [
                'required',
                'date',
                Rule::unique('appointments', 'appointment_at')->where(
                    fn ($query) => $query
                        ->where('police_station_id', $this->input('police_station_id'))
                        ->where('status', '!=', 'cancelled')
                ),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'application_request_id.required' => 'Izaberite zahtev za koji zakazujete termin.',
            'application_request_id.exists' => 'Izabrani zahtev ne postoji.',
            'application_request_id.unique' => 'Za ovaj zahtev je već zakazan termin.',
            'police_station_id.required' => 'Izaberite policijsku stanicu.',
            'police_station_id.exists' => 'Izabrana policijska stanica ne postoji.',
            'appointment_at.required' => 'Izaberite datum i vreme termina.',
            'appointment_at.date' => 'Datum i vreme termina nisu u ispravnom formatu.',
            'appointment_at.unique' => 'Izabrani termin u ovoj policijskoj stanici je već zauzet. Molimo izaberite drugo vreme.',
        ];
    }
}
