<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi bentuk input untuk halaman form checkout (GET /checkout).
 * Parameter berasal dari query string. multi_city didukung sebagai
 * perjalanan 2 rute sehingga return_flight_id wajib diisi.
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
            'return_flight_id' => ['nullable', 'integer', 'exists:flights,id', 'different:flight_id', 'required_if:trip_type,multi_city'],
            'total_passengers' => ['nullable', 'integer', 'min:1'],
            'trip_type'        => ['required', Rule::in(['one_way', 'round_trip', 'multi_city'])],
            'insurance'        => ['nullable', 'boolean'],
            'baggage'          => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'trip_type.in' => 'Jenis perjalanan tidak valid.',
            'return_flight_id.different' => 'Penerbangan Rute 2 tidak boleh sama dengan penerbangan Rute 1.',
            'return_flight_id.required_if' => 'Penerbangan Rute 2 wajib dipilih untuk perjalanan multi_city.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'total_passengers' => max(1, (int) $this->query('total_passengers', 1)),
            'trip_type'        => $this->query('trip_type', 'one_way'),
            'insurance'        => (int) $this->query('insurance', 0),
            'baggage'          => (int) $this->query('baggage', 0),
        ]);
    }
}
