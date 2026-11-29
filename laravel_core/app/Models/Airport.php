<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    use HasFactory;

    // 1. Daftarkan kolom database yang boleh diisi secara massal
    protected $fillable = [
        'airport_name',
        'iata_code',
        'city_name',
        'country',
    ];

    /**
     * Relasi: Satu bandara bisa memiliki banyak penerbangan keberangkatan
     */
    public function departureFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'departure_airport_id');
    }

    /**
     * Relasi: Satu bandara bisa memiliki banyak penerbangan kedatangan
     */
    public function arrivalFlights(): HasMany
    {
        return $this->hasMany(Flight::class, 'arrival_airport_id');
    }
}