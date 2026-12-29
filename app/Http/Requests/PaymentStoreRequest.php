<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'application_request_id' => ['required', 'integer', 'exists:application_requests,id', 'unique:payments,application_request_id'],
            'reference_number' => ['nullable', 'string', 'max:60', 'unique:payments,reference_number'],
            'amount' => ['nullable', 'numeric', 'min:0.01', 'max:99999999.99'],
            'method' => ['required', 'string', 'in:card,slip', 'max:30'],
            'card_holder' => ['nullable', 'string', 'max:120'],
            'card_number' => ['nullable', 'string', 'max:25'],
            'card_expiry' => ['nullable', 'string', 'max:10'],
            'card_cvv' => ['nullable', 'string', 'max:4'],
        ];
    }

    public function messages(): array
    {
        return [
            'application_request_id.required' => 'Izaberite zahtev za plaćanje.',
            'application_request_id.exists' => 'Izabrani zahtev ne postoji.',
            'application_request_id.unique' => 'Za ovaj zahtev već postoji evidentirana uplata.',
            'reference_number.unique' => 'Poziv na broj je već iskorišćen.',
            'amount.required' => 'Iznos takse je obavezan.',
            'amount.numeric' => 'Iznos takse mora biti broj.',
            'method.required' => 'Izaberite način plaćanja.',
            'method.in' => 'Način plaćanja mora biti online kartica ili uplatnica.',
        ];
    }
}
