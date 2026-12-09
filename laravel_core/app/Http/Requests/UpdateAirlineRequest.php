<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAirlineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $airlineId = $this->route('id');

        return [
            'name'      => ['required', 'string', 'max:255'],
            'iata_code' => ['required', 'string', 'max:5', Rule::unique('airlines', 'iata_code')->ignore($airlineId)],
            'logo'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'      => 'Nama maskapai wajib diisi.',
            'iata_code.required' => 'Kode IATA maskapai wajib diisi.',
            'iata_code.unique'   => 'Kode IATA maskapai sudah terdaftar.',
            'logo.image'         => 'File logo harus berupa gambar.',
            'logo.max'           => 'Ukuran file logo maksimal 2 MB.',
        ];
    }
}
