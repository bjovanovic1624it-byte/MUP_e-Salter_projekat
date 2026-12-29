<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ParsesDmyDates;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentUpdateRequest extends FormRequest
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
        $appointment = $this->route('appointment');

        $appointmentAtRules = ['required', 'date'];
        if ($this->input('status') !== 'cancelled') {
            $appointmentAtRules[] = Rule::unique('appointments', 'appointment_at')
                ->where(
                    fn ($query) => $query
                        ->where('police_station_id', $this->input('police_station_id'))
                        ->where('status', '!=', 'cancelled')
                )
                ->ignore($appointment?->id);
        }

        return [
            'police_station_id' => ['required', 'integer', 'exists:police_stations,id'],
            'appointment_at' => $appointmentAtRules,
            'status' => ['nullable', 'string', 'in:booked,rescheduled,completed,cancelled', 'max:30'],
        ];
    }

    public function messages(): array
    {
        return [
            'appointment_at.unique' => 'Izabrani termin u ovoj policijskoj stanici je već zauzet. Molimo izaberite drugo vreme.',
        ];
    }
}
