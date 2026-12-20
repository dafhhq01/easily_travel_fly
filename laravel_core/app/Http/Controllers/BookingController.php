<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\PaymentAttempt;
use App\Http\Requests\CheckoutFormRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Services\DokuService;
use App\Services\OrderStatusTransitionService;
use App\Support\SafeError;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Passenger;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    /**
     * Menyimpan data booking dan data penumpang massal ke database (+ Upload KTP & Passport)
     */
    public function store(StoreBookingRequest $request)
    {
        $validated = $request->validated();

        // Simpan dokumen identitas ke disk private dan ampan path-nya.
        // File tidak disimpan dalam transaksi DB, sehingga dilakukan kompensasi
        // (hapus file) jika transaksi gagal setelah file terupload (no orphan).
        $storedPaths = [];
        try {
            foreach ($validated['passengers'] as $index => &$passenger) {
                if (isset($passenger['ktp_file'])) {
                    $file = $passenger['ktp_file'];
                    $name = 'ktp_' . Str::random(24) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('documents/ktp', $name, 'private');
                    $passenger['ktp_path'] = $path;
                    $storedPaths[$index]['ktp'] = $path;
                    unset($passenger['ktp_file']);
                }

                if (isset($passenger['passport_file'])) {
                    $file = $passenger['passport_file'];
                    $name = 'passport_' . Str::random(24) . '.' . $file->getClientOriginalExtension();
                    $path = $file->storeAs('documents/passport', $name, 'private');
                    $passenger['passport_path'] = $path;
                    $storedPaths[$index]['passport'] = $path;
                    unset($passenger['passport_file']);
                }
            }
        } catch (\Exception $e) {
            $this->deleteStoredPaths($storedPaths);
            return back()->withErrors('Gagal menyimpan dokumen identitas. Silakan coba lagi.')->withInput();
        }

        try {
            $booking = app(BookingService::class)->create($validated, $request->user());

            return redirect()->route('checkout.review', $booking->id);
        } catch (\Illuminate\Validation\ValidationException $e) {
            $this->deleteStoredPaths($storedPaths);
            return back()->withErrors($e->validator)->withInput();
        } catch (\Exception $e) {
            $this->deleteStoredPaths($storedPaths);
            SafeError::log($e, SafeError::id(), [
                'endpoint' => 'checkout.store',
                'user_id' => $request->user()?->id,
            ]);
            return back()->withErrors('Terjadi kesalahan sistem saat mengamankan tiket.')->withInput();
        }
    }

    /**
     * Kompensasi: hapus file yang telah diunggah jika transaksi DB gagal,
     * sehingga tidak tersisa file orphan di storage private.
     */
    protected function deleteStoredPaths(array $storedPaths): void
    {
        foreach ($storedPaths as $paths) {
            foreach ($paths as $path) {
                if ($path) {
                    Storage::disk('private')->delete($path);
                }
            }
        }
    }

    /**
     * Menampilkan Form Input Data Penumpang & Pemesan
     */
    public function checkoutForm(CheckoutFormRequest $request)
    {
        $validated = $request->validated();

        $flightId = $validated['flight_id'];
        $returnFlightId = $validated['return_flight_id'] ?? null;
        $totalPassengers = $validated['total_passengers'];
        $tripType = $validated['trip_type'];
        $hasInsurance = $validated['insurance'] ?? 0;
        $hasBaggage = $validated['baggage'] ?? 0;

        // Load data tiket keberangkatan
        $flight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($flightId);

        // Load data tiket kepulangan / lanjutan (jika ada)
        $returnFlight = null;
        if (in_array($tripType, ['round_trip', 'multi_city']) && !empty($returnFlightId)) {
            $returnFlight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($returnFlightId);
        }

        // KALKULASI HARGA TIKET DASAR
        $outboundTotal = $flight->price * $totalPassengers;
        $returnTotal = $returnFlight ? ($returnFlight->price * $totalPassengers) : 0;
        $totalTicketPrice = $outboundTotal + $returnTotal;

        // MULTIPLIER UNTUK HALAMAN CHECKOUT
        $tripMultiplier = in_array($tripType, ['round_trip', 'multi_city']) ? 2 : 1;

        // Kalkulasi addons berdasarkan konfigurasi (P1-3/P1-4)
        $insuranceUnit = (int) config('booking.addons.insurance.price', 75000);
        $baggageUnit = (int) config('booking.addons.baggage.price', 150000);
        $multiplier = in_array($tripType, ['round_trip', 'multi_city']) ? (int) config('booking.round_trip_multiplier', 2) : 1;
        $adminFee = (int) config('booking.fees.admin_fee', 0);
        $tax = (int) config('booking.fees.tax', 0);

        $totalInsurancePrice = $hasInsurance ? ($insuranceUnit * $totalPassengers * $multiplier) : 0;
        $totalBaggagePrice = $hasBaggage ? ($baggageUnit * $totalPassengers * $multiplier) : 0;

        $grandTotal = $totalTicketPrice + $totalInsurancePrice + $totalBaggagePrice + $adminFee + $tax;

        return view('frontend.checkout', [
            'flight'          => $flight,
            'returnFlight'    => $returnFlight,
            'totalPassengers' => $totalPassengers,
            'tripType'        => $tripType,
            'hasInsurance'    => $hasInsurance,
            'hasBaggage'      => $hasBaggage,
            'grandTotal'      => $grandTotal
        ]);
    }

    /**
     * Menampilkan halaman review order sebelum pembayaran Midtrans
     */
    public function reviewOrder(int $id)
    {
        $booking = Booking::with([
            'flight.airline',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'returnFlight.airline',
            'returnFlight.departureAirport',
            'returnFlight.arrivalAirport',
            'passengers',
        ])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        app(DokuService::class)->syncIfPending($booking);

        return view('frontend.review', compact('booking'));
    }

    /**
     * Menampilkan halaman detail riwayat pesanan untuk sisi kustomer/user
     */
    public function showDetails($id)
    {
        $booking = Booking::with([
            'flight.airline',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'returnFlight.airline',
            'returnFlight.departureAirport',
            'returnFlight.arrivalAirport',
            'passengers'
        ])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        app(DokuService::class)->syncIfPending($booking);

        return view('frontend.order-detail', compact('booking'));
    }

    /**
     * Menghasilkan token/URL pembayaran sesuai payment gateway aktif (Midtrans / DOKU Checkout).
     *
     * Referensi transaksi, provider, token/URL, amount, expiry, dan status
     * ditulis dan dibaca dari tabel payment_attempts (P1-5). Kolom lama
     * midtrans_snap_token / midtrans_order_id di bookings hanya dijaga sebagai
     * fallback baca untuk data lama.
     */
    public function getSnapToken($id)
    {
        $correlationId = SafeError::id();
        $booking = Booking::with(['user'])->where('user_id', auth()->id())->findOrFail($id);
        $gateway = config('services.payment_gateway', 'midtrans');

        if ($gateway === 'doku') {
            app(DokuService::class)->syncIfPending($booking);
            $booking->refresh();
        }

        // Guard status pembayaran untuk SEMUA gateway (DOKU & Midtrans),
        // termasuk sebelum mengembalikan token/URL yang sudah tersimpan.
        $paymentStatus = strtolower((string) $booking->payment_status);
        if ($paymentStatus === strtolower(OrderStatusTransitionService::PAYMENT_PAID)) {
            return SafeError::api('Pesanan ini sudah lunas.', 409, $correlationId);
        }

        $isPayable = in_array($paymentStatus, ['pending', 'pending payment', 'unpaid'], true)
            && !in_array(strtolower((string) $booking->order_status), ['cancelled', 'expired'], true);
        if (!$isPayable) {
            return SafeError::api('Pesanan ini tidak lagi aktif untuk pembayaran.', 409, $correlationId);
        }

        if ($gateway === 'doku') {
            // --- DOKU CHECKOUT ---
            // Baca payment URL terbaru dari payment_attempts (provider doku).
            $attempt = $booking->latestPaymentAttempt('doku');
            if ($attempt && $attempt->token && filter_var($attempt->token, FILTER_VALIDATE_URL)) {
                return response()->json([
                    'payment_url' => $attempt->token,
                    'correlation_id' => $correlationId,
                ]);
            }

            // Fallback baca data lama: midtrans_snap_token berisi URL DOKU.
            $legacy = $booking->midtrans_snap_token;
            if ($legacy && filter_var($legacy, FILTER_VALIDATE_URL)) {
                return response()->json([
                    'payment_url' => $legacy,
                    'correlation_id' => $correlationId,
                ]);
            }

            try {
                $paymentUrl = app(DokuService::class)->createPayment($booking);

                $this->recordPaymentAttempt($booking, 'doku', $booking->booking_code, $paymentUrl, (int) $booking->total_price);

                return response()->json([
                    'payment_url' => $paymentUrl,
                    'correlation_id' => $correlationId,
                ]);
            } catch (\Exception $e) {
                SafeError::log($e, $correlationId, [
                    'booking_code' => $booking->booking_code,
                    'gateway' => 'doku',
                    'endpoint' => 'checkout.payment.token',
                ]);

                return SafeError::api('Gagal membuat sesi pembayaran.', 500, $correlationId);
            }
        }

        // --- MIDTRANS ---
        // Coba ambil snap token terbaru dari payment_attempts (provider midtrans).
        $attempt = $booking->latestPaymentAttempt('midtrans');
        if ($attempt && $attempt->token && !filter_var($attempt->token, FILTER_VALIDATE_URL)) {
            return response()->json([
                'token' => $attempt->token,
                'correlation_id' => $correlationId,
            ]);
        }

        // Fallback baca data lama: midtrans_snap_token berisi snap token (bukan URL).
        $legacy = $booking->midtrans_snap_token;
        if ($legacy && !filter_var($legacy, FILTER_VALIDATE_URL)) {
            return response()->json([
                'token' => $legacy,
                'correlation_id' => $correlationId,
            ]);
        }

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = (bool) config('services.midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('services.midtrans.is_3ds', true);

        // Normalisasi nama (maks. 30 char untuk BCA VA) & nomor HP (awalan +62/0, maks. 30 char untuk BNI VA).
        $rawName = trim((string) preg_replace('/\s+/', ' ', (string) ($booking->contact_name ?: ($booking->user?->name ?? 'Pelanggan'))));
        $customerName = mb_substr($rawName !== '' ? $rawName : 'Pelanggan', 0, 30);

        $rawPhone = trim((string) $booking->contact_phone);
        $hasPlus = str_starts_with($rawPhone, '+');
        $digits = (string) preg_replace('/\D+/', '', $rawPhone);
        if ($digits === '') {
            $customerPhone = '';
        } elseif (str_starts_with($digits, '62')) {
            $customerPhone = '+' . $digits;
        } elseif ($hasPlus) {
            $customerPhone = '+' . $digits;
        } elseif (str_starts_with($digits, '0')) {
            $customerPhone = $digits;
        } else {
            $customerPhone = '0' . $digits;
        }
        $customerPhone = mb_substr($customerPhone, 0, 30);

        $customerEmail = trim((string) ($booking->contact_email ?: ($booking->user?->email ?? '')));

        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code,
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => array_filter([
                'first_name' => $customerName,
                'email'      => $customerEmail,
                'phone'      => $customerPhone,
            ], fn ($value) => $value !== ''),
            'expiry' => [
                'start_time' => date("Y-m-d H:i:s O"),
                'unit' => 'minutes',
                'duration' => 30,
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            $this->recordPaymentAttempt($booking, 'midtrans', $booking->booking_code, $snapToken, (int) $booking->total_price);

            return response()->json([
                'token' => $snapToken,
                'correlation_id' => $correlationId,
            ]);
        } catch (\Exception $e) {
            SafeError::log($e, $correlationId, [
                'booking_code' => $booking->booking_code,
                'gateway' => 'midtrans',
                'endpoint' => 'checkout.payment.token',
            ]);

            return SafeError::api('Gagal membuat token pembayaran.', 500, $correlationId);
        }
    }

    /**
     * Catat upaya pembayaran baru ke payment_attempts (idempoten: update
     * attempt yang sudah ada untuk booking + provider yang sama).
     */
    protected function recordPaymentAttempt(Booking $booking, string $provider, string $reference, string $token, int $amount): void
    {
        PaymentAttempt::updateOrCreate(
            ['booking_id' => $booking->id, 'provider' => $provider],
            [
                'provider_reference' => $reference,
                'token' => $token,
                'amount' => $amount,
                'currency' => config('booking.currency', 'IDR'),
                'status' => 'pending',
                'expires_at' => now()->addMinutes(30),
            ]
        );
    }
}
