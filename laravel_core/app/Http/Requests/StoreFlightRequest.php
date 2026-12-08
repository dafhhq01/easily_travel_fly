<?php

namespace App\Http\Requests;

use App\Models\Flight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi penerbitan jadwal penerbangan (store & bulk create melalui
 * repeat_days) di Admin/FlightController (P1-6 & P1-12).
 *
 * Seluruh batch divalidasi di awal oleh controller dalam satu transaksi;
 * Form Request hanya menangani bentuk input dan aturan per-record.
 */
class StoreFlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'airline_id'           => ['required', 'integer', 'exists:airlines,id'],
            'departure_airport_id' => ['required', 'integer', 'exists:airports,id'],
            'arrival_airport_id'   => ['required', 'integer', 'exists:airports,id'],
            'flight_number'        => ['required', 'string', 'max:20', 'uppercase'],
            'airplane_name'        => ['required', 'string', 'max:50'],
            'available_seats'      => ['required', 'integer', 'min:0', 'max:10000'],
            'departure_time'       => ['required', 'date'],
            'arrival_time'         => ['required', 'date', 'after:departure_time'],
            'class'                => ['required', Rule::in(['Ekonomi', 'Bisnis', 'Business', 'First Class'])],
            'price'                => ['required', 'numeric', 'min:0', 'max:1000000000'],
            'status'               => ['nullable', Rule::in(['active', 'inactive', 'archived'])],
            'repeat_days'          => ['nullable', 'integer', 'min:1', 'max:60'],
            'idempotency_key'      => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'class.in' => 'Kelas harus bernilai Ekonomi, Business, atau First Class.',
            'price.max' => 'Harga tiket melebihi batas maksimal yang diizinkan.',
            'available_seats.max' => 'Jumlah kursi melebihi batas maksimal yang diizinkan.',
            'arrival_time.after' => 'Waktu tiba harus lebih akhir dari waktu berangkat.',
            'idempotency_key.max' => 'Kunci idempotensi terlalu panjang.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('flight_number')) {
            $this->merge(['flight_number' => strtoupper(trim($this->flight_number))]);
        }
        if ($this->has('repeat_days') && $this->repeat_days === '') {
            $this->merge(['repeat_days' => 1]);
        }
    }
}
