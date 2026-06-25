<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Passenger extends Model
{
    use HasFactory;

    // Daftarkan kolom agar data penumpang massal bisa tersimpan
    protected $fillable = [
        'booking_id',
        'type',
        'full_name',
        'id_type',
        'id_number',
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