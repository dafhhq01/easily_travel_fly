<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAirportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'airport_name' => ['required', 'string', 'max:255'],
            'iata_code'    => ['required', 'string', 'max:5', 'unique:airports,iata_code'],
            'city_name'    => ['required', 'string', 'max:255'],
            'country'      => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'airport_name.required' => 'Nama bandara wajib diisi.',
            'iata_code.required'    => 'Kode IATA bandara wajib diisi.',
            'iata_code.unique'      => 'Kode IATA bandara sudah terdaftar.',
            'city_name.required'    => 'Nama kota wajib diisi.',
            'country.required'      => 'Negara wajib diisi.',
        ];
    }
}
