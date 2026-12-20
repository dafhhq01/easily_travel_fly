<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\PaymentAttempt;
use App\Services\DokuService;
use App\Services\OrderStatusTransitionService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Transaction;

class ReconcilePendingPayments extends Command
{
    protected $signature = 'payments:reconcile-pending
                            {--provider= : Hanya reconcile provider tertentu (midtrans|doku)}';

    protected $description = 'Reconcile status transaksi pembayaran pending ke API provider (idempoten)';

    public function handle(): int
    {
        config(['services.payment_gateway' => config('services.payment_gateway', 'midtrans')]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production', false);
        Config::$isSanitized = config('services.midtrans.is_sanitized', true);

        $providers = $this->option('provider')
            ? [trim((string) $this->option('provider'))]
            : ['midtrans', 'doku'];

        $transitionService = app(OrderStatusTransitionService::class);
        $dokuService = app(DokuService::class);

        $processed = 0;
        $alerts = 0;

        foreach ($providers as $provider) {
            $attempts = PaymentAttempt::where('provider', $provider)
                ->where('status', 'pending')
                ->whereNotNull('expires_at')
                ->with('booking')
                ->get();

            foreach ($attempts as $attempt) {
                $booking = $attempt->booking;
                if (!$booking || $booking->payment_status !== OrderStatusTransitionService::PAYMENT_PENDING) {
                    continue;
                }

                $providerStatus = $this->checkProviderStatus($provider, $attempt, $dokuService);
                if ($providerStatus === null) {
                    continue; // API tidak dapat dihubungi, lewati dan coba lagi pada jadwal berikutnya
                }

                $localAmount = (int) $attempt->amount;
                $providerAmount = (int) ($providerStatus['amount'] ?? $localAmount);
                $providerStatusStr = strtoupper((string) ($providerStatus['status'] ?? ''));

                // Deteksi perbedaan nominal → alert log (idempoten, tidak mengubah state).
                if ($providerAmount > 0 && $providerAmount !== $localAmount) {
                    $alerts++;
                    Log::warning('[reconcile-pending] nominal tidak cocok', [
                        'provider' => $provider,
                        'booking_code' => $booking->booking_code,
                        'provider_reference' => $attempt->provider_reference,
                        'local_amount' => $localAmount,
                        'provider_amount' => $providerAmount,
                    ]);
                    $this->warn("Nominal tidak cocok pada {$booking->booking_code} ({$provider}).");
                }

                // Reconcile status berdasarkan provider (idempoten via transition service).
                if ($providerStatusStr === 'SUCCESS' || $providerStatusStr === 'SETTLEMENT' || $providerStatusStr === 'CAPTURE') {
                    $transitionService->transitionPayment(
                        $booking,
                        OrderStatusTransitionService::PAYMENT_PAID,
                        'system',
                        'Rekonsiliasi pending via '.$provider.': status provider lunas.',
                        null,
                        'system'
                    );
                    $processed++;
                    $this->info("{$booking->booking_code} disetel lunas via rekonsiliasi {$provider}.");
                } elseif (in_array($providerStatusStr, ['FAILED', 'EXPIRED', 'DENY', 'CANCEL'], true)) {
                    $transitionService->transitionPayment(
                        $booking,
                        OrderStatusTransitionService::PAYMENT_FAILED,
                        'system',
                        'Rekonsiliasi pending via '.$provider.': status provider gagal/kedaluwarsa.',
                        null,
                        'system'
                    );
                    $processed++;
                    $this->info("{$booking->booking_code} disetel gagal via rekonsiliasi {$provider}.");
                }
            }
        }

        $this->info("Selesai: {$processed} booking direkonsiliasi, {$alerts} peringatan nominal.");

        Log::info('Rekonsiliasi pembayaran pending selesai', [
            'providers' => $providers,
            'reconciled' => $processed,
            'amount_mismatch_alerts' => $alerts,
        ]);

        return self::SUCCESS;
    }

    /**
     * Cek status transaksi ke provider. Kembalikan null jika API tidak dapat
     * dihubungi (akan dicoba lagi pada jadwal berikutnya).
     */
    protected function checkProviderStatus(string $provider, PaymentAttempt $attempt, DokuService $dokuService): ?array
    {
        try {
            if ($provider === 'doku') {
                $data = $dokuService->checkOrderStatus((string) $attempt->provider_reference);
                if (!$data) {
                    return null;
                }
                return [
                    'status' => $data['transaction']['status'] ?? '',
                    'amount' => $data['transaction']['amount'] ?? null,
                ];
            }

            // Midtrans: verifikasi status transaksi langsung ke server provider.
            $response = Transaction::status($attempt->provider_reference);
            return [
                'status' => $response->transaction_status ?? '',
                'amount' => $response->gross_amount ?? null,
            ];
        } catch (\Throwable $e) {
            Log::warning('[reconcile-pending] gagal mencentang provider', [
                'provider' => $provider,
                'reference' => $attempt->provider_reference,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }
}
