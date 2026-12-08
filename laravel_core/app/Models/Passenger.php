<?php

namespace App\Models;

use App\Casts\EncryptedField;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passenger extends Model
{
    use HasFactory;

    // DAFTARKAN SELURUH KOLOM BARU DI SINI AGAR LOLOS DARI MASALAH MASS ASSIGNMENT
    protected $fillable = [
        'booking_id',
        'type',
        // 'title',
        'full_name',
        'ktp_number',
        'passport_number',
        'ktp_path',
        'passport_path',
        'seat_number',
        'additional_baggage',
        'dob',
        'nationality',
        'phone_emergency',
    ];

    /**
     * Kolom identitas sensitif disimpan terenkripsi di database (P1-2).
     * Nilai difraksikan otomatis saat dibaca melalui model, tanpa mengubah
     * histori transaksi (booking/payment/log tetap utuh).
     */
    protected $casts = [
        'ktp_number' => EncryptedField::class,
        'passport_number' => EncryptedField::class,
        'dob' => 'date',
    ];

    /**
     * Relasi balik ke Booking
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
