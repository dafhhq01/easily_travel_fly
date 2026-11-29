<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Flight extends Model
{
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
    ];

    /**
     * Relasi ke model Airline (Maskapai)
     */
    public function airline(): BelongsTo
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    /**
     * Relasi ke model Airport (Bandara Asal)
     */
    public function departureAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'departure_airport_id');
    }

    /**
     * Relasi ke model Airport (Bandara Tujuan)
     */
    public function arrivalAirport(): BelongsTo
    {
        return $this->belongsTo(Airport::class, 'arrival_airport_id');
    }


    /**
     * Durasi penerbangan sebenarnya (sudah memperhitungkan perbedaan zona waktu)
     */
    public function getEstimatedDurationAttribute()
    {
        $depCity = strtolower($this->departureAirport->city_name);
        $arrCity = strtolower($this->arrivalAirport->city_name);

        // Inisialisasi offset standar zona waktu (WIB = +7)
        $depOffset = 7;
        $arrOffset = 7;

        // Deteksi timezone bandara keberangkatan
        if (
            str_contains($depCity, 'denpasar') ||
            str_contains($depCity, 'bali') ||
            str_contains($depCity, 'makassar') ||
            str_contains($depCity, 'lombok')
        ) {
            $depOffset = 8;
        } elseif (
            str_contains($depCity, 'jayapura') ||
            str_contains($depCity, 'ambon')
        ) {
            $depOffset = 9;
        }

        // Deteksi timezone bandara kedatangan
        if (
            str_contains($arrCity, 'denpasar') ||
            str_contains($arrCity, 'bali') ||
            str_contains($arrCity, 'makassar') ||
            str_contains($arrCity, 'lombok')
        ) {
            $arrOffset = 8;
        } elseif (
            str_contains($arrCity, 'jayapura') ||
            str_contains($arrCity, 'ambon')
        ) {
            $arrOffset = 9;
        }

        $carbonDep = \Carbon\Carbon::parse($this->departure_time);
        $carbonArr = \Carbon\Carbon::parse($this->arrival_time);

        // Logika asli (tidak diubah)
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
