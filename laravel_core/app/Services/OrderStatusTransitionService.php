<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\OrderStatusLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Satu titik kebenaran untuk transisi status pesanan.
 *
 * Memisahkan status pembayaran (payment_status) dari pemenuhan tiket
 * (order_status/fulfillment), dengan guard transisi dan audit trail
 * melalui order_status_logs (P0-3 & P0-4).
 *
 * Semua transisi dijalankan dalam DB::transaction dengan row lock pada booking
 * sehingga race condition webhook tidak dapat menimpa status yang lebih baru.
 */
class OrderStatusTransitionService
{
    // --- Status pembayaran ---
    public const PAYMENT_PENDING = 'pending';
    public const PAYMENT_PAID = 'paid';
    public const PAYMENT_FAILED = 'failed';
    public const PAYMENT_REFUNDED = 'refunded';

    // --- Status pemenuhan tiket (fulfillment) ---
    public const FULFILLMENT_AWAITING_TICKET = 'awaiting_ticket';
    public const FULFILLMENT_TICKET_UPLOADED = 'ticket_uploaded';
    public const FULFILLMENT_COMPLETED = 'completed';
    public const FULFILLMENT_CANCELLED = 'cancelled';

    private const PAYMENT_ALLOWED = [
        self::PAYMENT_PENDING => [self::PAYMENT_PAID, self::PAYMENT_FAILED],
        self::PAYMENT_PAID => [self::PAYMENT_REFUNDED],
    ];

    private const FULFILLMENT_ALLOWED = [
        self::FULFILLMENT_AWAITING_TICKET => [self::FULFILLMENT_TICKET_UPLOADED, self::FULFILLMENT_CANCELLED],
        self::FULFILLMENT_TICKET_UPLOADED => [self::FULFILLMENT_COMPLETED],
    ];

    /**
     * Transisi status pembayaran dengan guard monotonik.
     * Status 'paid' tidak dapat diturunkan oleh event non-refund yang datang terlambat.
     *
     * @param  string  $actor  ID user atau 'webhook'|'system'
     */
    public function transitionPayment(
        Booking $booking,
        string $to,
        string $actor,
        ?string $note = null,
        ?string $providerEventId = null,
        ?string $source = 'webhook'
    ): Booking {
        return DB::transaction(function () use ($booking, $to, $actor, $note, $providerEventId, $source) {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $booking->refresh();

            $from = $booking->payment_status;

            if ($from === $to) {
                // Idempoten: event ulang untuk status yang sama, tidak ada perubahan.
                return $booking;
            }

            $allowed = self::PAYMENT_ALLOWED[$from] ?? [];
            if (!in_array($to, $allowed, true)) {
                Log::warning('Transisi pembayaran ditolak', [
                    'booking_code' => $booking->booking_code,
                    'from' => $from,
                    'to' => $to,
                    'actor' => $actor,
                ]);
                return $booking;
            }

            // Guard monotonik: paid tidak boleh turun kecuali refund.
            if ($from === self::PAYMENT_PAID && $to !== self::PAYMENT_REFUNDED) {
                Log::warning('Penurunan status paid dari event non-refund ditolak', [
                    'booking_code' => $booking->booking_code,
                    'from' => $from,
                    'to' => $to,
                ]);
                return $booking;
            }

            $booking->update(['payment_status' => $to, 'paid_at' => $to === self::PAYMENT_PAID ? now() : null]);

            $this->logTransition($booking, 'payment_status', $from, $to, $actor, $note, $source, $providerEventId);

            return $booking;
        });
    }

    /**
     * Transisi status pemenuhan tiket (fulfillment) dengan guard.
     * Upload e-tiket hanya memindahkan fulfillment ke ticket_uploaded, TIDAK
     * mengubah status pembayaran.
     */
    public function transitionFulfillment(
        Booking $booking,
        string $to,
        string $actor,
        ?string $note = null,
        ?string $source = 'admin'
    ): Booking {
        return DB::transaction(function () use ($booking, $to, $actor, $note, $source) {
            $booking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $booking->refresh();

            $from = $booking->order_status;

            if ($from === $to) {
                return $booking;
            }

            $allowed = self::FULFILLMENT_ALLOWED[$from] ?? [];
            if (!in_array($to, $allowed, true)) {
                Log::warning('Transisi fulfillment ditolak', [
                    'booking_code' => $booking->booking_code,
                    'from' => $from,
                    'to' => $to,
                    'actor' => $actor,
                ]);
                return $booking;
            }

            $booking->update(['order_status' => $to]);

            $this->logTransition($booking, 'order_status', $from, $to, $actor, $note, $source);

            return $booking;
        });
    }

    /**
     * Catat audit trail ke order_status_logs.
     */
    protected function logTransition(
        Booking $booking,
        string $field,
        string $from,
        string $to,
        string $actor,
        ?string $note,
        ?string $source,
        ?string $providerEventId = null
    ): void {
        OrderStatusLog::create([
            'booking_id' => $booking->id,
            'from_status' => $from,
            'to_status' => $to,
            'changed_by' => is_numeric($actor) ? (int) $actor : null,
            'note' => $note ?? "Transisi {$field} dari {$from} ke {$to} ({$source})",
            'source' => $source,
            'provider_event_id' => $providerEventId,
        ]);
    }
}
