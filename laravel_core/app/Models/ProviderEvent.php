<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProviderEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'provider',
        'event_id',
        'type',
        'payload',
        'processed_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'processed_at' => 'datetime',
    ];

    /**
     * Cek apakah event provider dengan ID tertentu telah diproses.
     */
    public static function isProcessed(string $provider, string $eventId): bool
    {
        return static::where('provider', $provider)
            ->where('event_id', $eventId)
            ->whereNotNull('processed_at')
            ->exists();
    }

    /**
     * Tandai event sebagai diproses.
     */
    public static function markProcessed(string $provider, string $eventId, ?array $payload = null): void
    {
        static::updateOrCreate(
            ['provider' => $provider, 'event_id' => $eventId],
            ['type' => $payload['type'] ?? null, 'payload' => $payload, 'processed_at' => now()]
        );
    }
}
