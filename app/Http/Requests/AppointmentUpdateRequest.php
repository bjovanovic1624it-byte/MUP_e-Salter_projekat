<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\ParsesDmyDates;
use Illuminate\Foundation\Http\FormRequest;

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
        return [
            'police_station_id' => ['required', 'integer', 'exists:police_stations,id'],
            'appointment_at' => ['required', 'date'],
            'status' => ['nullable', 'string', 'max:30'],
        ];
    }
}
