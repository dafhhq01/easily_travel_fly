<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi upload file PDF E-Tiket oleh admin pada detail pesanan.
 * Upload tiket hanya memengaruhi fulfillment (order_status), TIDAK
 * mengubah status pembayaran (payment_status) (P0-3).
 */
class UploadTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ticket_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'ticket_file.required' => 'Wajib memilih file e-tiket PDF sebelum menekan tombol upload.',
            'ticket_file.mimes'    => 'Format file ditolak! Dokumen e-tiket wajib berformat PDF.',
            'ticket_file.max'      => 'Ukuran file e-tiket terlalu besar! Maksimal ukuran file adalah 5 MB.',
            'ticket_file.file'     => 'File yang diupload tidak valid atau rusak.',
        ];
    }
}
