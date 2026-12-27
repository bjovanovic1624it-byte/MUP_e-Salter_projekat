<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'jmbg' => ['required', 'digits:13', 'unique:users,jmbg'],
            'phone' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Ime i prezime su obavezni.',
            'email.required' => 'Email adresa je obavezna.',
            'email.email' => 'Unesite ispravnu email adresu.',
            'email.unique' => 'Korisnik sa ovom email adresom već postoji.',
            'jmbg.required' => 'JMBG je obavezan.',
            'jmbg.digits' => 'JMBG mora sadržati tačno 13 cifara.',
            'jmbg.unique' => 'Nalog sa ovim JMBG-om je već registrovan.',
            'phone.required' => 'Broj mobilnog telefona je obavezan.',
            'password.required' => 'Lozinka je obavezna.',
            'password.min' => 'Lozinka mora imati najmanje 8 karaktera.',
            'password.confirmed' => 'Potvrda lozinke se ne poklapa.',
        ];
    }
}
