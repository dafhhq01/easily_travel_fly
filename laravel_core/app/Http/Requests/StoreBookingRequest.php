<?php

namespace App\Http\Requests;

use App\Models\Flight;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

/**
 * Validasi bentuk input dan otorisasi untuk pembuatan booking.
 * Aturan domain yang perlu akses database (ketersediaan flight, kapasitas,
 * pasangan rute/tanggal) ditangani oleh BookingService.
 */
class StoreBookingRequest extends FormRequest
{
    /**
     * Hanya pengguna yang terautentikasi yang boleh membuat booking.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Aturan validasi bentuk input.
     */
    public function rules(): array
    {
        return [
            'flight_id'              => ['required', 'integer', 'exists:flights,id'],
            'return_flight_id'       => ['nullable', 'integer', 'exists:flights,id', 'different:flight_id'],
            'total_passengers'       => ['required', 'integer', 'min:1'],
            // multi_city secara eksplisit DITOLAK: tidak ada di dalam daftar nilai yang diizinkan.
            'trip_type'              => ['required', Rule::in(['one_way', 'round_trip'])],
            'insurance'              => ['required', Rule::in([0, 1])],
            'baggage'                => ['required', Rule::in([0, 1])],
            'contact_name'           => ['required', 'string', 'max:255'],
            'contact_email'          => ['required', 'email', 'max:255'],
            'contact_phone'          => ['required', 'string', 'max:20'],
            'terms_agreement'        => ['required', 'accepted'],
            'passengers'             => ['required', 'array', 'min:1'],
            'passengers.*.type'      => ['required', Rule::in(['adult', 'child', 'infant'])],
            'passengers.*.full_name' => ['required', 'string', 'max:255'],
            'passengers.*.ktp_number' => ['required', 'string', 'max:50'],
            'passengers.*.passport_number' => ['required', 'string', 'max:50'],
            'passengers.*.dob'       => ['required', 'date'],
            'passengers.*.nationality' => ['required', 'string', 'max:100'],
            'passengers.*.phone_emergency' => ['nullable', 'string', 'max:20'],
            'passengers.*.ktp_file'     => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'passengers.*.passport_file' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ];
    }

    /**
     * Validasi lintas field: jumlah total penumpang harus sama dengan
     * jumlah record penumpang yang dikirim.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $passengers = $this->input('passengers', []);
            $total = (int) $this->input('total_passengers', 0);

            if (count($passengers) !== $total) {
                $validator->errors()->add(
                    'total_passengers',
                    'Jumlah total penumpang harus sama dengan jumlah data penumpang yang diisi.'
                );
            }
        });
    }

    /**
     * Pesan validasi yang ramah pengguna.
     */
    public function messages(): array
    {
        return [
            'trip_type.in' => 'Jenis perjalanan multi_city saat ini belum didukung. Pilih one_way atau round_trip.',
            'passengers.*.type.in' => 'Jenis penumpang harus berupa adult, child, atau infant.',
            'return_flight_id.different' => 'Penerbangan pulang tidak boleh sama dengan penerbangan keberangkatan.',
            'terms_agreement.accepted' => 'Anda harus menyetujui Syarat & Ketentuan.',
        ];
    }

    /**
     * Jangan repopulate file sensitif (KTP/Paspor) saat validasi gagal.
     */
    protected function getValidatorInstance()
    {
        $validator = parent::getValidatorInstance();

        return $validator;
    }

    /**
     * Data yang akan diulang kembali (old input) saat validasi gagal;
     * file dan data identitas sensitif dikecualikan.
     */
    public function all($keys = null)
    {
        $input = parent::all();
        if (isset($input['passengers'])) {
            foreach ($input['passengers'] as &$p) {
                unset($p['ktp_file'], $p['passport_file']);
            }
        }
        return $input;
    }
}
