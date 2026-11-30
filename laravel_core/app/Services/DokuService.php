<?php

namespace App\Services;

use App\Mail\PaymentSuccessMail;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use RuntimeException;

class DokuService
{
    protected string $env;
    protected string $clientId;
    protected string $secretKey;
    protected string $baseUrl;

    public function __construct()
    {
        $this->env = (string) config('services.doku.env', 'sandbox');
        $this->clientId = (string) config('services.doku.client_id', '');
        $this->secretKey = (string) config('services.doku.secret_key', '');
        $this->baseUrl = $this->env === 'production'
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com';
    }

    /**
     * Generate SHA-256 Digest (Base64 encoded) dari raw JSON body.
     */
    public function generateDigest(string $jsonBody): string
    {
        return base64_encode(hash('sha256', $jsonBody, true));
    }

    /**
     * Generate HMAC-SHA256 Signature sesuai spesifikasi DOKU Checkout.
     * Digest pada komponen signature tidak menggunakan prefix "SHA-256=",
     * dan dihilangkan untuk request GET (tanpa body).
     */
    public function generateSignature(
        string $clientId,
        string $requestId,
        string $requestTimestamp,
        string $requestTarget,
        string $digest = ''
    ): string {
        $components = [
            'Client-Id:' . $clientId,
            'Request-Id:' . $requestId,
            'Request-Timestamp:' . $requestTimestamp,
            'Request-Target:' . $requestTarget,
        ];

        if ($digest !== '') {
            $components[] = 'Digest:' . $digest;
        }

        $componentSignature = implode("\n", $components);

        return base64_encode(hash_hmac('sha256', $componentSignature, $this->secretKey, true));
    }

    /**
     * Membuat sesi pembayaran DOKU Checkout dan mengembalikan payment URL.
     */
    public function createPayment(Booking $booking, int $paymentDueMinutes = 30): string
    {
        if (empty($this->clientId) || empty($this->secretKey)) {
            throw new RuntimeException('Konfigurasi DOKU_CLIENT_ID atau DOKU_SECRET_KEY belum diatur.');
        }

        $requestTarget = '/checkout/v1/payment';
        $requestId = (string) Str::uuid();
        $requestTimestamp = gmdate('Y-m-d\TH:i:s\Z');

        $rawPhone = (string) ($booking->contact_phone ?? '');
        $sanitizedPhone = preg_replace('/[^0-9]/', '', $rawPhone);

        $payload = [
            'order' => [
                'amount' => (int) $booking->total_price,
                'invoice_number' => $booking->booking_code,
            ],
            'payment' => [
                'payment_due_date' => $paymentDueMinutes,
            ],
            'customer' => [
                'name' => $booking->contact_name ?: ($booking->user->name ?? 'Customer'),
                'email' => $booking->contact_email ?: ($booking->user->email ?? ''),
                'phone' => $sanitizedPhone,
            ],
        ];

        $jsonBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $digest = $this->generateDigest($jsonBody);
        $signature = $this->generateSignature(
            $this->clientId,
            $requestId,
            $requestTimestamp,
            $requestTarget,
            $digest
        );

        $response = Http::withHeaders([
            'Client-Id' => $this->clientId,
            'Request-Id' => $requestId,
            'Request-Timestamp' => $requestTimestamp,
            'Signature' => 'HMACSHA256=' . $signature,
            'Content-Type' => 'application/json',
        ])->withBody($jsonBody, 'application/json')
            ->post($this->baseUrl . $requestTarget);

        if (!$response->successful()) {
            throw new RuntimeException(
                'DOKU API error (' . $response->status() . '): ' . $response->body()
            );
        }

        $data = $response->json();
        $paymentUrl = $data['response']['payment']['url'] ?? null;

        if (empty($paymentUrl)) {
            throw new RuntimeException('DOKU API tidak mengembalikan payment.url.');
        }

        $booking->update([
            'midtrans_snap_token' => $paymentUrl,
            'midtrans_order_id' => $booking->booking_code,
        ]);

        return $paymentUrl;
    }

    /**
     * Verifikasi signature webhook DOKU menggunakan raw request body.
     */
    public function verifyWebhookSignature(Request $request): bool
    {
        if (empty($this->clientId) || empty($this->secretKey)) {
            return false;
        }

        $clientId = (string) $request->header('Client-Id', '');
        $requestId = (string) $request->header('Request-Id', '');
        $requestTimestamp = (string) $request->header('Request-Timestamp', '');
        $signatureHeader = (string) $request->header('Signature', '');

        if ($clientId === '' || $requestId === '' || $requestTimestamp === '' || $signatureHeader === '') {
            return false;
        }

        if (!hash_equals($this->clientId, $clientId)) {
            return false;
        }

        $requestTarget = '/' . ltrim($request->path(), '/');
        $rawBody = $request->getContent();
        $digest = $this->generateDigest($rawBody);

        $expectedSignature = 'HMACSHA256=' . $this->generateSignature(
            $clientId,
            $requestId,
            $requestTimestamp,
            $requestTarget,
            $digest
        );

        return hash_equals($expectedSignature, $signatureHeader);
    }

    /**
     * Mengecek status transaksi langsung ke DOKU Order Status API (GET /orders/v1/status/{invoice_number}).
     */
    public function checkOrderStatus(string $invoiceNumber): ?array
    {
        if (empty($this->clientId) || empty($this->secretKey) || $invoiceNumber === '') {
            return null;
        }

        $requestTarget = '/orders/v1/status/' . rawurlencode($invoiceNumber);
        $requestId = (string) Str::uuid();
        $requestTimestamp = gmdate('Y-m-d\TH:i:s\Z');

        $signature = $this->generateSignature(
            $this->clientId,
            $requestId,
            $requestTimestamp,
            $requestTarget
        );

        $response = Http::timeout(5)->withHeaders([
            'Client-Id' => $this->clientId,
            'Request-Id' => $requestId,
            'Request-Timestamp' => $requestTimestamp,
            'Signature' => 'HMACSHA256=' . $signature,
        ])->get($this->baseUrl . $requestTarget);

        if (!$response->successful()) {
            Log::warning('DOKU Check Status API gagal', [
                'invoice_number' => $invoiceNumber,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return null;
        }

        $data = $response->json();

        return is_array($data) ? $data : null;
    }

    /**
     * Menerapkan status transaksi DOKU ke model Booking secara idempoten (dipakai webhook & check status).
     */
    public function applyTransactionStatus(Booking $booking, string $transactionStatus): string
    {
        $status = strtoupper(trim($transactionStatus));

        if ($status === 'SUCCESS') {
            if ($booking->order_status === 'Paid' && $booking->paid_at !== null) {
                return 'already_paid';
            }

            $booking->update([
                'payment_status' => 'Success',
                'order_status'   => 'Paid',
                'paid_at'        => now(),
            ]);

            $recipientEmail = $booking->user?->email ?: $booking->contact_email;
            if (!empty($recipientEmail)) {
                Mail::to($recipientEmail)->send(new PaymentSuccessMail($booking));
            }

            return 'paid';
        }

        if (in_array($status, ['FAILED', 'EXPIRED'], true)) {
            if ($booking->order_status !== 'Paid') {
                $booking->update([
                    'payment_status' => 'Failed/Expired',
                    'order_status'   => 'Cancelled',
                ]);
            }

            return 'cancelled';
        }

        return 'pending';
    }

    /**
     * Sinkronisasi status booking dari DOKU Order Status API sebagai fallback jika webhook belum masuk.
     */
    public function syncOrderStatus(Booking $booking): bool
    {
        if ($booking->order_status === 'Paid' && $booking->paid_at !== null) {
            return true;
        }

        $data = $this->checkOrderStatus((string) $booking->booking_code);
        $transactionStatus = (string) ($data['transaction']['status'] ?? '');

        if ($transactionStatus === '') {
            return false;
        }

        $result = $this->applyTransactionStatus($booking, $transactionStatus);

        Log::info('DOKU Order Status disinkronkan via API', [
            'booking_code' => $booking->booking_code,
            'transaction_status' => $transactionStatus,
            'result' => $result,
        ]);

        return in_array($result, ['paid', 'already_paid'], true);
    }

    /**
     * Helper aman untuk sinkronisasi otomatis hanya jika gateway DOKU aktif dan booking masih Pending Payment.
     */
    public function syncIfPending(Booking $booking): bool
    {
        if (
            config('services.payment_gateway') !== 'doku'
            || $booking->order_status !== 'Pending Payment'
            || !filter_var($booking->midtrans_snap_token, FILTER_VALIDATE_URL)
        ) {
            return false;
        }

        try {
            $booking->loadMissing('user');
            $synced = $this->syncOrderStatus($booking);
            $booking->refresh();

            return $synced;
        } catch (\Throwable $e) {
            Log::warning('Gagal sinkronisasi status DOKU', [
                'booking_code' => $booking->booking_code,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
