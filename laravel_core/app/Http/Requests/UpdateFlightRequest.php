<?php

namespace App\Http\Requests;

use App\Models\Flight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi pembaruan jadwal penerbangan di Admin/FlightController::update
 * (P1-6). Flight yang sudah memiliki booking/hold aktif tidak boleh diubah
 * atribut perjalanannya (rute, maskapai, kelas, waktu).
 */
class UpdateFlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $flightId = $this->route('id');
        $flight = $flightId ? Flight::find($flightId) : null;
        $locked = $flight ? $flight->isLockedByBookings() : false;

        $rules = [
            'airline_id'           => ['sometimes', 'required', 'integer', 'exists:airlines,id'],
            'departure_airport_id' => ['sometimes', 'required', 'integer', 'exists:airports,id'],
            'arrival_airport_id'   => ['sometimes', 'required', 'integer', 'exists:airports,id'],
            'flight_number'        => ['sometimes', 'required', 'string', 'max:20', 'uppercase'],
            'airplane_name'        => ['sometimes', 'required', 'string', 'max:50'],
            'available_seats'      => ['sometimes', 'required', 'integer', 'min:0', 'max:10000'],
            'departure_time'       => ['sometimes', 'required', 'date'],
            'arrival_time'         => ['sometimes', 'required', 'date', 'after:departure_time'],
            'class'                => ['sometimes', 'required', Rule::in(['Ekonomi', 'Bisnis', 'Business', 'First Class'])],
            'price'                => ['sometimes', 'required', 'numeric', 'min:0', 'max:1000000000'],
            'status'               => ['sometimes', 'nullable', Rule::in(['active', 'inactive', 'archived'])],
            'is_available'         => ['sometimes', 'boolean'],
        ];

        // Jika terkena booking/hold, atribut perjalanan hanya boleh dibaca
        // (sometimes agar tidak wajib, dan akan dibandingkan di controller).
        if ($locked) {
            $lockedFields = [
                'departure_airport_id',
                'arrival_airport_id',
                'flight_number',
                'class',
                'departure_time',
                'arrival_time',
                'airline_id',
            ];
            foreach ($lockedFields as $field) {
                $rules[$field] = 'sometimes';
            }
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'class.in' => 'Kelas harus bernilai Ekonomi, Business, atau First Class.',
            'price.max' => 'Harga tiket melebihi batas maksimal yang diizinkan.',
            'available_seats.max' => 'Jumlah kursi melebihi batas maksimal yang diizinkan.',
            'arrival_time.after' => 'Waktu tiba harus lebih akhir dari waktu berangkat.',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('flight_number')) {
            $this->merge(['flight_number' => strtoupper(trim($this->flight_number))]);
        }
        if ($this->has('is_available')) {
            $this->merge(['is_available' => filter_var($this->is_available, FILTER_VALIDATE_BOOLEAN)]);
        }
    }
}
