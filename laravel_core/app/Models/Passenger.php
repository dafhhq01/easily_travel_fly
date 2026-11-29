<?php

namespace App\Models;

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
        'phone_emergency'
    ];

    /**
     * Relasi balik ke Booking
     */
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
