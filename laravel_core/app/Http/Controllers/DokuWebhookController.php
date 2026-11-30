<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\DokuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DokuWebhookController extends Controller
{
    /**
     * Menangani notifikasi webhook otomatis dari DOKU Checkout
     */
    public function handleNotification(Request $request, DokuService $dokuService)
    {
        Log::info('DOKU Webhook masuk', [
            'path' => '/' . ltrim($request->path(), '/'),
            'client_id' => $request->header('Client-Id'),
            'request_id' => $request->header('Request-Id'),
            'request_timestamp' => $request->header('Request-Timestamp'),
            'has_signature' => $request->hasHeader('Signature'),
        ]);

        if (!$dokuService->verifyWebhookSignature($request)) {
            Log::warning('DOKU Webhook signature invalid', [
                'client_id' => $request->header('Client-Id'),
                'request_id' => $request->header('Request-Id'),
                'request_timestamp' => $request->header('Request-Timestamp'),
                'signature' => $request->header('Signature'),
                'path' => '/' . ltrim($request->path(), '/'),
            ]);
            return response()->json(['message' => 'Invalid signature'], 401);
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
        ]);

        if (empty($invoiceNumber)) {
            return response()->json(['message' => 'Invoice number missing, ignored'], 200);
        }

        $booking = Booking::with('user')->where('booking_code', $invoiceNumber)->first();

        // Kembalikan 200 OK jika booking tidak ditemukan agar DOKU tidak melakukan retry berlebihan
        if (!$booking) {
            return response()->json(['message' => 'Booking tidak ditemukan, diabaikan'], 200);
        }

        $result = $dokuService->applyTransactionStatus($booking, $transactionStatus);

        if ($result === 'already_paid') {
            return response()->json(['message' => 'Webhook sudah diproses sebelumnya']);
        }

        return response()->json(['message' => 'Webhook DOKU berhasil diproses']);
    }
}
