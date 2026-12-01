<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use App\Services\DokuService;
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
    public function checkoutForm(Request $request)
    {
        $flightId = $request->query('flight_id');
        $returnFlightId = $request->query('return_flight_id');

        $totalPassengers = (int) $request->query('total_passengers', 1);
        if ($totalPassengers < 1) {
            $totalPassengers = 1;
        }
        $tripType = $request->query('trip_type', 'one_way');

        // multi_city tidak didukung; tolak secara eksplisit agar konsisten
        // dengan validasi di StoreBookingRequest.
        if ($tripType === 'multi_city') {
            abort(403, 'Jenis perjalanan multi_city saat ini belum didukung.');
        }

        $hasInsurance = $request->query('insurance', 0);
        $hasBaggage = $request->query('baggage', 0);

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

        // Kalkulasi addons dikali multiplier
        $totalInsurancePrice = $hasInsurance ? (75000 * $totalPassengers * $tripMultiplier) : 0;
        $totalBaggagePrice = $hasBaggage ? (150000 * $totalPassengers * $tripMultiplier) : 0;

        $grandTotal = $totalTicketPrice + $totalInsurancePrice + $totalBaggagePrice;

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
        $booking = Booking::with(['flight.airline', 'flight.departureAirport', 'flight.arrivalAirport', 'passengers'])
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
     * Menghasilkan token/URL pembayaran sesuai payment gateway aktif (Midtrans / DOKU Checkout)
     */
    public function getSnapToken($id)
    {
        $booking = Booking::with(['user'])->where('user_id', auth()->id())->findOrFail($id);

        if (config('services.payment_gateway') === 'doku') {
            // --- DOKU CHECKOUT ---
            app(DokuService::class)->syncIfPending($booking);
            if ($booking->order_status === 'Paid') {
                return response()->json(['error' => 'Pesanan ini sudah lunas.'], 409);
            }

            if ($booking->midtrans_snap_token && filter_var($booking->midtrans_snap_token, FILTER_VALIDATE_URL)) {
                return response()->json(['payment_url' => $booking->midtrans_snap_token]);
            }

            try {
                $paymentUrl = app(DokuService::class)->createPayment($booking);

                return response()->json(['payment_url' => $paymentUrl]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Gagal membuat sesi pembayaran.'], 500);
            }
        } else {
            // --- MIDTRANS ---
            if ($booking->midtrans_snap_token && !filter_var($booking->midtrans_snap_token, FILTER_VALIDATE_URL)) {
                return response()->json(['token' => $booking->midtrans_snap_token]);
            }

            Config::$serverKey = env('MIDTRANS_SERVER_KEY');
            Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
            Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
            Config::$is3ds = env('MIDTRANS_IS_3DS', true);

            $params = [
                'transaction_details' => [
                    'order_id' => $booking->booking_code,
                    'gross_amount' => (int) $booking->total_price,
                ],
                'customer_details' => [
                    'first_name' => 'EASILY TRAVEL FLY',
                    'email'      => $booking->user->email,
                    'phone'      => $booking->contact_phone,
                ],
                'expiry' => [
                    'start_time' => date("Y-m-d H:i:s O"),
                    'unit' => 'minutes',
                    'duration' => 30
                ]
            ];

            try {
                $snapToken = Snap::getSnapToken($params);

                $booking->update([
                    'midtrans_snap_token' => $snapToken,
                    'midtrans_order_id' => $booking->booking_code
                ]);

                return response()->json(['token' => $snapToken]);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Gagal membuat token pembayaran.'], 500);
            }
        }
    }
}
