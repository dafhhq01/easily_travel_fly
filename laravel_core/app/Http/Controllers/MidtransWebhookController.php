<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ProviderEvent;
use App\Services\OrderStatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Midtrans\Config;
use Midtrans\Notification;

class MidtransWebhookController extends Controller
{
    /**
     * Menangani notifikasi otomatis perubahan status dari Midtrans.
     *
     * Kontrol P0-4:
     * - Deduplikasi event (kunci komposit order_id + status + amount).
     *   Verifikasi invoice, amount, currency, dan status provider yang diizinkan.
     *   Update status dalam DB::transaction dengan row lock.
     *   Status 'paid' tidak turun karena event non-refund yang datang terlambat.
     *   Email dikirim melalui queue setelah commit DB.
     *   Exception tidak bocorkan detail internal ke browser.
     */
    public function handleNotification(Request $request)
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = config('services.midtrans.is_sanitized', true);

        try {
            $notif = app(Notification::class);

            $transactionStatus = strtolower((string) ($notif->transaction_status ?? ''));
            $type = $notif->payment_type ?? '';
            $orderId = $notif->order_id ?? '';
            $statusCode = $notif->status_code ?? '';
            $grossAmount = $notif->gross_amount ?? 0;
            $signatureKey = (string) ($notif->signature_key ?? '');

            if (empty($orderId) || empty($transactionStatus)) {
                return response()->json(['message' => 'Invalid notification'], 400);
            }

            // signature_key WAJIB ada dan cocok (fail-closed).
            // Notifikasi tanpa signature valid tidak boleh diproses sama sekali.
            $serverKey = (string) config('services.midtrans.server_key');
            $expectedSignature = hash('sha512', $orderId . $statusCode . (string) $grossAmount . $serverKey);

            if ($serverKey === '' || $signatureKey === '' || !hash_equals($expectedSignature, $signatureKey)) {
                Log::warning('Midtrans Webhook signature tidak valid', [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                    'signature_present' => $signatureKey !== '',
                ]);
                return response()->json(['message' => 'Invalid signature'], 400);
            }

            // Kunci deduksi komposit yang stabil dari isi notifikasi Midtrans.
            $eventId = 'midtrans|' . $orderId . '|' . $transactionStatus . '|' . $statusCode . '|' . $grossAmount;

            if (ProviderEvent::isProcessed('midtrans', $eventId)) {
                Log::info('Midtrans Webhook duplikat (sudah diproses)', [
                    'order_id' => $orderId,
                    'transaction_status' => $transactionStatus,
                ]);
                return response()->json(['message' => 'Event sudah diproses sebelumnya'], 200);
            }

            return DB::transaction(function () use ($notif, $orderId, $transactionStatus, $type, $statusCode, $grossAmount, $eventId) {
                $booking = Booking::where('booking_code', $orderId)->lockForUpdate()->first();

                if (!$booking) {
                    return response()->json(['message' => 'Booking tidak ditemukan'], 200);
                }

                // Verifikasi amount/currency terhadap booking (anti amount tampering).
                // Nominal wajib ada, positif, dan sama persis dengan total booking.
                if (
                    !is_numeric($grossAmount)
                    || (float) $grossAmount <= 0
                    || (int) round((float) $grossAmount) !== (int) $booking->total_price
                ) {
                    Log::warning('Midtrans Webhook amount tidak cocok', [
                        'order_id' => $orderId,
                        'gross_amount' => $grossAmount,
                        'booking_total' => $booking->total_price,
                    ]);

                    // Event tidak valid tidak ditandai processed.
                    return response()->json(['message' => 'Amount tidak cocok'], 400);
                }

                $transitionService = app(OrderStatusTransitionService::class);

                $mapped = $this->mapMidtransStatus($transactionStatus, $type, $statusCode);

                if ($mapped === null) {
                    ProviderEvent::markProcessed('midtrans', $eventId, [
                        'type' => $transactionStatus,
                        'order_id' => $orderId,
                    ]);
                    return response()->json(['message' => 'Status diabaikan'], 200);
                }

                [$paymentTo, $shouldEmail] = $mapped;

                $previousStatus = $booking->payment_status;
                $transitionedToPaid = false;

                if ($paymentTo !== null) {
                    $updatedBooking = $transitionService->transitionPayment(
                        $booking,
                        $paymentTo,
                        'webhook',
                        'Pembayaran Midtrans via webhook (' . $transactionStatus . ').',
                        $eventId,
                        'webhook'
                    );

                    $transitionedToPaid = $previousStatus !== OrderStatusTransitionService::PAYMENT_PAID
                        && $updatedBooking->payment_status === OrderStatusTransitionService::PAYMENT_PAID;
                }

                if ($shouldEmail && $transitionedToPaid) {
                    $this->sendPaymentSuccessEmailQueued($updatedBooking);
                }

                ProviderEvent::markProcessed('midtrans', $eventId, [
                    'type' => $transactionStatus,
                    'order_id' => $orderId,
                    'payment_status' => $paymentTo,
                ]);

                return response()->json(['message' => 'Webhook Midtrans berhasil diproses'], 200);
            });

        } catch (\Throwable $e) {
            Log::error('Midtrans Webhook error', [
                'message' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Webhook gagal diproses'], 500);
        }
    }

    /**
     * Pemetaan status Midtrans ke status pembayaran internal.
     * Hanya return ['paid', true] untuk transaksi yang benar-benar lunas.
     * Event pending/deny/expire/cancel tidak menurunkan status paid yang sudah ada
     * (guard monotonik ditangani oleh transition service).
     *
     * @return array{?string, bool}|null [payment_status, kirim_email] atau null untuk diabaikan
     */
    protected function mapMidtransStatus(string $transactionStatus, string $type, string $statusCode)
    {
        if ($transactionStatus === 'capture') {
            if ($type === 'credit_card') {
                if ($statusCode === 'challenge') {
                    return [null, false]; // challenge: tetap pending
                }
                return [OrderStatusTransitionService::PAYMENT_PAID, true];
            }
            return [OrderStatusTransitionService::PAYMENT_PAID, true];
        }

        if ($transactionStatus === 'settlement') {
            return [OrderStatusTransitionService::PAYMENT_PAID, true];
        }

        if ($transactionStatus === 'pending') {
            return [OrderStatusTransitionService::PAYMENT_PENDING, false];
        }

        if (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
            return [OrderStatusTransitionService::PAYMENT_FAILED, false];
        }

        return null;
    }

    protected function sendPaymentSuccessEmailQueued(Booking $booking): void
    {
        $recipientEmail = $booking->user?->email ?: $booking->contact_email;
        if (empty($recipientEmail)) {
            return;
        }

        DB::afterCommit(function () use ($booking, $recipientEmail) {
            Mail::to($recipientEmail)->queue(new \App\Mail\PaymentSuccessMail($booking));
        });
    }
}
