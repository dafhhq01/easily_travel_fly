<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Airline extends Model
{
    use HasFactory;
    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';
    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'name',
        'iata_code',
        'logo_path',
        'is_active',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Scope: hanya maskapai yang aktif.
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Scope: maskapai yang tidak aktif atau arsip (tidak bisa dipesan pelanggan).
     */
    public function scopeNotActive($query)
    {
        return $query->whereIn('status', [self::STATUS_INACTIVE, self::STATUS_ARCHIVED]);
    }

    /**
     * Relasi ke penerbangan.
     */
    public function flights(): HasMany
    {
        return $this->hasMany(Flight::class, 'airline_id');
    }

    /**
     * Apakah maskapai masih direferensikan oleh penerangan (dan seterusnya
     * oleh transaksi), sehingga tidak boleh dihapus secara fisik.
     */
    public function hasDependentFlights(): bool
    {
        return $this->flights()->exists();
    }
}
