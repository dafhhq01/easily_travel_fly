<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Flight extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_ARCHIVED = 'archived';

    use HasFactory;

    protected $fillable = [
        'airline_id',
        'departure_airport_id',
        'arrival_airport_id',
        'flight_number',
        'airplane_name',
        'departure_time',
        'arrival_time',
        'class',
        'price',
        'is_available',
        'available_seats',
        'luggage_capacity',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'price' => 'integer',
        'available_seats' => 'integer',
    ];

    /**
     * Scope: hanya penerbangan yang aktif dan tersedia untuk dipesan.
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE)
            ->where('is_available', true);
    }

    /**
     * Scope: penerbangan yang tidak aktif atau arsip (tidak bisa dipesan).
     */
    public function scopeNotActive($query)
    {
        return $query->whereIn('status', [self::STATUS_INACTIVE, self::STATUS_ARCHIVED]);
    }

    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'flight_id');
    }

    public function returnBookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'return_flight_id');
    }

    public function seatHolds(): HasMany
    {
        return $this->hasMany(SeatHold::class);
    }

    /**
     * Apakah flight sudah memiliki booking atau hold aktif, sehingga atribut
     * perjalanan (rute, maskapai, kelas, waktu, kapasitas) tidak boleh diubah
     * melalui CRUD admin biasa (P0-8).
     */
    public function isLockedByBookings(): bool
    {
        return $this->bookings()->exists()
            || $this->returnBookings()->exists()
            || $this->seatHolds()->active()->exists();
    }

    /**
     * Kapasitas tersisa dengan mempertimbangkan hold aktif yang belum
     * dikonfirmasi/dilepas.
     */
    public function effectiveAvailableSeats(): int
    {
        $held = $this->seatHolds()->active()->sum('seats_held');

        return max(0, (int) $this->available_seats - (int) $held);
    }

    /**
     * Durasi penerbangan sebenarnya (sudah memperhitungkan perbedaan zona waktu)
     */
    public function getEstimatedDurationAttribute()
    {
        $depCity = strtolower($this->departureAirport?->city_name ?? '');
        $arrCity = strtolower($this->arrivalAirport?->city_name ?? '');

        $depOffset = 7;
        $arrOffset = 7;

        if (str_contains($depCity, 'denpasar') || str_contains($depCity, 'bali') || str_contains($depCity, 'makassar') || str_contains($depCity, 'lombok')) {
            $depOffset = 8;
        } elseif (str_contains($depCity, 'jayapura') || str_contains($depCity, 'ambon')) {
            $depOffset = 9;
        }

        if (str_contains($arrCity, 'denpasar') || str_contains($arrCity, 'bali') || str_contains($arrCity, 'makassar') || str_contains($arrCity, 'lombok')) {
            $arrOffset = 8;
        } elseif (str_contains($arrCity, 'jayapura') || str_contains($arrCity, 'ambon')) {
            $arrOffset = 9;
        }

        $carbonDep = \Carbon\Carbon::parse($this->departure_time);
        $carbonArr = \Carbon\Carbon::parse($this->arrival_time);

        $rawMinutes = $carbonDep->diffInMinutes($carbonArr);
        $timezoneGapMinutes = ($arrOffset - $depOffset) * 60;

        $totalMinutes = $rawMinutes - $timezoneGapMinutes;

        $trueHours = floor($totalMinutes / 60);
        $trueMinutes = $totalMinutes % 60;

        return [
            'hours' => $trueHours,
            'minutes' => $trueMinutes,
            'short' => ($trueHours > 0 ? $trueHours . 'j ' : '') . ($trueMinutes > 0 ? $trueMinutes . 'm' : '0m'),
            'long' => ($trueHours > 0 ? $trueHours . ' Jam ' : '') . ($trueMinutes > 0 ? $trueMinutes . ' Menit' : '0 Menit'),
            'total_minutes' => $totalMinutes,
        ];
    }
}
