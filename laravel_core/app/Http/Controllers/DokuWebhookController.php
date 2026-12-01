<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\ProviderEvent;
use App\Services\DokuService;
use App\Services\OrderStatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DokuWebhookController extends Controller
{
    /**
     * Menangani notifikasi webhook otomatis dari DOKU Checkout.
     *
     * Kontrol P0-4:
     * - Deduplikasi event/provider (Request-Id) sehingga replay tidak diproses dua kali.
     *   Validasi umur Request-Timestamp terhadap toleransi resmi.
     *   Signature header tidak dituliskan ke log.
     *   Update status dalam DB::transaction dengan row lock (melalui transition service).
     *   Status 'paid' tidak turun karena event non-refund yang datang terlambat.
     *   Email dikirim melalui queue setelah commit DB.
     */
    public function handleNotification(Request $request, DokuService $dokuService): \Symfony\Component\HttpFoundation\Response
    {
        $clientId = (string) $request->header('Client-Id', '');
        $requestId = (string) $request->header('Request-Id', '');
        $requestTimestamp = (string) $request->header('Request-Timestamp', '');
        $signature = (string) $request->header('Signature', '');

        // Log ringkas tanpa signature/token sensitif.
        Log::info('DOKU Webhook masuk', [
            'path' => '/' . ltrim($request->path(), '/'),
            'client_id' => $clientId,
            'request_id' => $requestId,
            'request_timestamp' => $requestTimestamp,
            'has_signature' => $signature !== '',
        ]);

        if (!$dokuService->verifyWebhookSignature($request)) {
            Log::warning('DOKU Webhook signature invalid', [
                'client_id' => $clientId,
                'request_id' => $requestId,
                'request_timestamp' => $requestTimestamp,
                'path' => '/' . ltrim($request->path(), '/'),
            ]);
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        // Validasi umur timestamp request DOKU (anti replay dengan timestamp tua).
        if (!$dokuService->isWebhookTimestampValid($requestTimestamp)) {
            Log::warning('DOKU Webhook timestamp di luar toleransi', [
                'client_id' => $clientId,
                'request_id' => $requestId,
                'request_timestamp' => $requestTimestamp,
                'path' => '/' . ltrim($request->path(), '/'),
            ]);
            return response()->json(['message' => 'Request timestamp expired'], 401);
        }

        // Deduplikasi event: Request-Id yang sudah diproses tidak diproses ulang.
        if ($requestId !== '' && ProviderEvent::isProcessed('doku', $requestId)) {
            Log::info('DOKU Webhook duplikat (sudah diproses)', [
                'client_id' => $clientId,
                'request_id' => $requestId,
            ]);
            return response()->json(['message' => 'Event sudah diproses sebelumnya'], 200);
        }

        $payload = json_decode($request->getContent(), true);
        if (!is_array($payload)) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $invoiceNumber = $payload['order']['invoice_number'] ?? null;
        $transactionStatus = strtoupper((string) ($payload['transaction']['status'] ?? ''));

        Log::info('DOKU Webhook payload terverifikasi', [
            'invoice_number' => $invoiceNumber,
            'transaction_status' => $transactionStatus,
            'request_id' => $requestId,
        ]);

        if (empty($invoiceNumber)) {
            return response()->json(['message' => 'Invoice number missing, ignored'], 200);
        }

        return DB::transaction(function () use ($invoiceNumber, $transactionStatus, $requestId, $payload, $dokuService) {
            // Row lock pada booking agar webhook paralel tidak saling menimpa.
            $booking = Booking::where('booking_code', $invoiceNumber)->lockForUpdate()->first();

            if (!$booking) {
                return response()->json(['message' => 'Booking tidak ditemukan, diabaikan'], 200);
            }

            $result = $dokuService->applyTransactionStatus($booking, $transactionStatus, $requestId);

            // Tandai event provider sebagai diproses (deduplikasi).
            ProviderEvent::markProcessed('doku', $requestId, [
                'type' => $transactionStatus,
                'invoice_number' => $invoiceNumber,
                'booking_code' => $booking->booking_code,
            ]);

            return response()->json(['message' => 'Webhook DOKU berhasil diproses', 'result' => $result], 200);
        });
    }
}
