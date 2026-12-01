<?php

namespace App\Models;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SeatHold extends Model
{
    use HasFactory;

    public const STATUS_HELD = 'held';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_RELEASED = 'released';
    public const STATUS_EXPIRED = 'expired';

    protected $fillable = [
        'flight_id',
        'booking_id',
        'seats_held',
        'status',
        'expires_at',
        'released_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'released_at' => 'datetime',
        'seats_held' => 'integer',
    ];

    public function flight(): BelongsTo
    {
        return $this->belongsTo(Flight::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    /**
     * Konfirmasi hold saat pembayaran lunas. Kursi sudah dikurangi pada saat
     * hold dibuat, sehingga konfirmasi hanya menandai status.
     */
    public function confirm(): void
    {
        if ($this->status === self::STATUS_HELD) {
            $this->update(['status' => self::STATUS_CONFIRMED]);
        }
    }

    /**
     * Konfirmasi semua hold milik booking secara idempoten.
     */
    public static function confirmAll(Booking $booking): void
    {
        $booking->seatHolds()->active()->each(function ($hold) {
            $hold->confirm();
        });
    }

    /**
     * Lepaskan kursi secara idempoten. Hanya sekali: hold yang sudah
     * released/expired tidak akan mempengaruhi available_seats dua kali.
     */
    public function release(): void
    {
        if ($this->status !== self::STATUS_HELD) {
            return;
        }

        $this->flight->increment('available_seats', $this->seats_held);

        $this->update([
            'status' => self::STATUS_RELEASED,
            'released_at' => now(),
        ]);
    }

    /**
     * Lepaskan semua hold milik booking secara idempolen dan mengembalikan
     * available_seats ke masing-masing Flight.
     */
    public static function releaseAll(Booking $booking): void
    {
        $booking->seatHolds()->active()->each(function ($hold) {
            $hold->release();
        });
    }

    /**
     * Tandai hold sebagai kedaluwarsa dan kembalikan kursi (idempoten).
     */
    public function expire(): void
    {
        if ($this->status !== self::STATUS_HELD) {
            return;
        }

        $this->flight->increment('available_seats', $this->seats_held);

        $this->update([
            'status' => self::STATUS_EXPIRED,
            'released_at' => now(),
        ]);
    }

    /**
     * Scope: hold yang masih aktif dan telah melewati batas waktu kedaluwarsa.
     */
    public function scopeExpired($query)
    {
        return $query->where('status', self::STATUS_HELD)
            ->where('expires_at', '<', now());
    }

    /**
     * Scope: hold yang masih aktif (belum dikonfirmasi/di-release).
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_HELD);
    }
}
