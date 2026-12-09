<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

/**
 * Validasi bentuk input untuk halaman form checkout (GET /checkout).
 * Parameter berasal dari query string. multi_city ditolak secara eksplisit
 * agar konsisten dengan StoreBookingRequest.
 */
class CheckoutFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'flight_id'        => ['required', 'integer', 'exists:flights,id'],
            'return_flight_id' => ['nullable', 'integer', 'exists:flights,id', 'different:flight_id'],
            'total_passengers' => ['nullable', 'integer', 'min:1'],
            'trip_type'        => ['required', Rule::in(['one_way', 'round_trip'])],
            'insurance'        => ['nullable', 'boolean'],
            'baggage'          => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'trip_type.in' => 'Jenis perjalanan multi_city saat ini belum didukung. Pilih one_way atau round_trip.',
            'return_flight_id.different' => 'Penerbangan pulang tidak boleh sama dengan penerbangan keberangkatan.',
        ];
    }

    /**
     * multi_city ditolak dengan 403 (bukan redirect validasi biasa) agar
     * perilaku lama checkout GET tetap terlindungi (P0-6).
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator): void
    {
        if ($this->input('trip_type') === 'multi_city') {
            throw new HttpResponseException(
                response()->redirectTo(url()->previous() ?? route('home'))->setStatusCode(403)
            );
        }

        parent::failedValidation($validator);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'total_passengers' => max(1, (int) $this->query('total_passengers', 1)),
            'trip_type'        => $this->query('trip_type', 'one_way'),
            'insurance'        => (int) $this->query('insurance', 0),
            'baggage'          => (int) $this->query('baggage', 0),
        ]);

        // multi_city secara eksplisit DITOLAK: tidak ada di dalam daftar nilai
        // yang diizinkan, sehingga Rule::in akan menghasilkan error validasi.
    }
}
