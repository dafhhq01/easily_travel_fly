<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    // Daftarkan kolom agar lolos dari error Mass Assignment
    protected $fillable = [
        'user_id',
        'booking_code',
        'contact_name',      // Tambahkan ini
        'contact_email',     // Tambahkan ini
        'contact_phone',
        'trip_type',
        'flight_id',
        'return_flight_id',
        'insurance_price', 
        'baggage_price',
        'total_price',
        'payment_status',
        'order_status',
        'midtrans_snap_token',
        'midtrans_order_id',
        'ticket_file_path',
        'admin_notes',
        'paid_at',
        'snapshot',
        'snapshot_at',
    ];

    protected $casts = [
        'snapshot' => 'array',
        'snapshot_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * Relasi ke User (Pembeli)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Flight (Penerbangan Pergi)
     */
    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class, 'flight_id');
    }

    /**
     * Relasi ke Flight (Penerbangan Pulang)
     */
    public function returnFlight(): BelongsTo
    {
        return $this->belongsTo(Flight::class, 'return_flight_id');
    }

    /**
     * Relasi ke data Penumpang Massal
     */
    public function passengers(): HasMany
    {
        return $this->hasMany(Passenger::class);
    }

    /**
     * Relasi ke semua record SeatHold (outbound + return) milik booking ini.
     */
    public function seatHolds(): HasMany
    {
        return $this->hasMany(SeatHold::class);
    }

    /**
     * Relasi ke semua upaya pembayaran (payment attempt) milik booking ini.
     * Satu booking boleh memiliki beberapa attempt (per provider), namun hanya
     * satu pembayaran yang terkonfirmasi (P1-5).
     */
    public function paymentAttempts(): HasMany
    {
        return $this->hasMany(PaymentAttempt::class);
    }

    /**
     * Attempt pembayaran terbaru untuk provider tertentu.
     */
    public function latestPaymentAttempt(?string $provider = null): ?PaymentAttempt
    {
        $query = $this->paymentAttempts()->latest();
        if ($provider) {
            $query->where('provider', $provider);
        }
        return $query->first();
    }
}
