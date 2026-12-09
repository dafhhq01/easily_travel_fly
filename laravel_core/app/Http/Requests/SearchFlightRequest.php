<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi bentuk input untuk pencarian penerbangan (FlightController::search).
 * Semua parameter diambil dari query string; aturan ketersediaan seat/kapasitas
 * tetap ditangani oleh service/controller setelah lolos bentuk validasi ini.
 */
class SearchFlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isReturnFlight = $this->query('outbound_id') !== null
            && $this->query('outbound_id') !== '';

        return [
            'departure_airport_id' => ['required', 'integer', 'exists:airports,id'],
            'arrival_airport_id'   => ['required', 'integer', 'exists:airports,id', 'different:departure_airport_id'],
            'departure_date'       => ['required', 'date', 'after_or_equal:today'],
            'trip_type'            => ['required', Rule::in(['one_way', 'round_trip', 'multi_city'])],
            'return_date'          => $isReturnFlight
                ? ['nullable', 'date']
                : ['nullable', 'required_if:trip_type,round_trip', 'date', 'after_or_equal:departure_date'],
            'leg2_departure_id'    => ['nullable', 'required_if:trip_type,multi_city', 'exists:airports,id'],
            'leg2_arrival_id'      => ['nullable', 'required_if:trip_type,multi_city', 'exists:airports,id', 'different:leg2_departure_id'],
            'leg2_date'            => ['nullable', 'required_if:trip_type,multi_city', 'date', 'after_or_equal:departure_date'],
            'adults'               => ['required', 'integer', 'min:1'],
            'children'             => ['required', 'integer', 'min:0'],
            'infants'              => ['required', 'integer', 'min:0'],
            'flight_class'         => ['required', 'string', Rule::in(['Ekonomi', 'Bisnis', 'Business', 'First Class'])],
            'promo_code'           => ['nullable', 'string', 'max:50'],
            'outbound_id'          => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'departure_airport_id.different' => 'Bandara tujuan harus berbeda dari bandara keberangkatan.',
            'arrival_airport_id.different'   => 'Bandara tujuan harus berbeda dari bandara keberangkatan.',
            'leg2_arrival_id.different'      => 'Bandara tujuan leg 2 harus berbeda dari bandara keberangkatan leg 2.',
            'flight_class.in'                => 'Kelas penerbangan tidak valid.',
            'departure_date.after_or_equal'  => 'Tanggal keberangkatan tidak boleh di masa lalu.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Normalisasi nilai kosong menjadi null agar required_if berperilaku
        // sesuai ekspektasi pada query string.
        foreach (['return_date', 'leg2_departure_id', 'leg2_arrival_id', 'leg2_date', 'promo_code', 'outbound_id'] as $field) {
            if ($this->query($field) === '' || $this->query($field) === null) {
                $this->merge([$field => null]);
            }
        }

        $isReturnFlight = $this->query('outbound_id') !== null
            && $this->query('outbound_id') !== '';

        // Anti-ketahan: jika tanggal pulang diisi dan lebih awal dari tanggal
        // keberangkatan (bukan mode pilih pulang), samakan dengan tanggal
        // keberangkatan agar aturan after_or_equal tidak menolaknya.
        if (!$isReturnFlight && $this->query('return_date') && $this->query('return_date') < $this->query('departure_date')) {
            $this->merge(['return_date' => $this->query('departure_date')]);
        }

        // Saat mode pilih pulang, sinkronkan return_date dengan departure_date.
        if ($isReturnFlight && $this->query('departure_date')) {
            $this->merge(['return_date' => $this->query('departure_date')]);
        }
    }
}
