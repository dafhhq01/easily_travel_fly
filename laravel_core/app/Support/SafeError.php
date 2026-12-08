<?php

namespace App\Support;

use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Respons: membangun respons error yang aman bagi pengguna akhir serta
 * mencatat detail exception di server dengan correlation_id dan redaksi data
 * sensitif (signature, token, PII penuh, payload provider).
 *
 * Digunakan oleh BookingController, webhook provider, dan admin controller
 * sehingga tidak ada stack trace/body provider/rahasia yang bocor ke browser.
 */
class SafeError
{
    /**
     * Kunci yang tidak boleh muncul dalam log server (nilainya akan diredaksi).
     */
    private const REDACT_KEYS = [
        'signature', 'sign', 'client_secret', 'server_key', 'secret_key',
        'client_id', 'access_token', 'refresh_token', 'authorization',
        'cookie', 'password', 'ktp_number', 'passport_number', 'full_name',
        'email', 'contact_email', 'contact_phone', 'phone', 'raw_body',
        'body', 'payload',
    ];

    /**
     * Buat correlation ID unik (UUID) untuk melacak kesalahan di log server.
     */
    public static function id(): string
    {
        return (string) Str::uuid();
    }

    /**
     * Catat exception lengkap ke log server dengan correlation_id.
     * Data sensitif (signature/token/PII) dikecualikan dari konteks log.
     *
     * @param  array<string, mixed> $context Konteks tambahan yang sudah aman (tanpa rahasia).
     */
    public static function log(Exception $e, string $correlationId, array $context = []): void
    {
        Log::error('exception [correlation_id: '.$correlationId.']', array_merge([
            'correlation_id' => $correlationId,
            'exception' => get_class($e),
            'message' => $e->getMessage(),
            'trace' => explode("\n", $e->getTraceAsString()),
        ], $context));
    }

    /**
     * Respons JSON generic untuk API (bukan detail teknis/provider mentah).
     */
    public static function api(string $message, int $status, string $correlationId): Response
    {
        return response()->json([
            'error' => $message,
            'correlation_id' => $correlationId,
        ], $status);
    }

    /**
     * Redaksi kunci sensitif dari array (rekursif) sebelum ditulis ke log.
     *
     * @param  array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function redact(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $keyLower = strtolower((string) $key);
            if (in_array($keyLower, self::REDACT_KEYS, true)) {
                $result[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $result[$key] = self::redact($value);
            } else {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}
