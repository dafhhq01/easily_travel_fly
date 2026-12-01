<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'from_status',
        'to_status',
        'changed_by',
        'note',
        'source',
        'provider_event_id',
    ];

    protected $casts = [
        'provider_event_id' => 'string',
    ];

    /**
     * Relasi balik ke Booking
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }
}
