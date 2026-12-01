<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Airport extends Model
{
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_ARCHIVED = 'archived';

    use HasFactory;

    protected $fillable = [
        'airport_name',
        'iata_code',
        'city_name',
        'country',
        'image_path',
        'is_popular',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Scope: hanya bandara yang aktif (tersedia untuk pencarian pemesanan).
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope: bandara nonaktif/arsip (tidak muncul di pencarian pelanggan).
     */
    public function scopeNotActive($query)
    {
        return $query->whereIn('status', [self::STATUS_INACTIVE, self::STATUS_ARCHIVED]);
    }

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

    /**
     * Apakah bandara masih digunakan oleh penerbangan mana pun.
     */
    public function hasDependentFlights(): bool
    {
        return $this->departureFlights()->exists() || $this->arrivalFlights()->exists();
    }
}
