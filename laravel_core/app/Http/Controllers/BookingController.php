<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Booking;
use App\Models\Passenger;
use Illuminate\Support\Facades\Auth;
use App\Services\DokuService;
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    /**
     * Menyimpan data booking dan data penumpang massal ke database (+ Upload KTP & Passport)
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data Pemesan & Array Penumpang
        $request->validate(
            [
                'flight_id'                    => 'required|exists:flights,id',
                'return_flight_id'             => 'nullable|exists:flights,id',
                'total_passengers'             => 'required|integer|min:1',
                'trip_type'                    => 'required|in:one_way,round_trip,multi_city',
                'insurance'                    => 'required|in:0,1',
                'baggage'                      => 'required|in:0,1',
                'contact_name'                 => 'required|string|max:255',
                'contact_email'                => 'required|email|max:255',
                'contact_phone'                => 'required|string|max:20',
                'terms_agreement'              => 'required|accepted',
                'passengers'                   => 'required|array|min:1',
                'passengers.*.full_name'       => 'required|string|max:255',
                'passengers.*.ktp_number'      => 'required|string|max:50',
                'passengers.*.passport_number' => 'required|string|max:50',
                'passengers.*.dob'             => 'required|date',
                'passengers.*.nationality'     => 'required|string|max:100',
                'passengers.*.phone_emergency' => 'nullable|string|max:20',
                'passengers.*.ktp_file' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    'max:5120',
                ],
                'passengers.*.passport_file' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    'max:5120',
                ],
            ],
            [
                'passengers.*.ktp_file.max' => 'Ukuran foto KTP maksimal 5 MB.',
                'passengers.*.passport_file.max' => 'Ukuran foto Paspor maksimal 5 MB.',
                'passengers.*.ktp_file.mimes' => 'Foto KTP hanya mendukung JPG atau PNG.',
                'passengers.*.passport_file.mimes' => 'Foto Paspor hanya mendukung JPG atau PNG.',
            ]
        );

        $flight = Flight::findOrFail($request->flight_id);

        $returnFlightId = $request->return_flight_id;
        $tripType = $request->trip_type;

        $returnFlight = null;
        if (in_array($tripType, ['round_trip', 'multi_city']) && !empty($returnFlightId)) {
            $returnFlight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($returnFlightId);
        }

        // PERHITUNGAN HARGA SEBELUM DISIMPAN KE DB
        $outboundTotal = $flight->price * $request->total_passengers;
        $returnTotal = $returnFlight ? ($returnFlight->price * $request->total_passengers) : 0;
        $totalTicketPrice = $outboundTotal + $returnTotal;

        $multiplier = in_array($request->trip_type, ['round_trip', 'multi_city']) ? 2 : 1;

        $totalInsurancePrice = $request->insurance ? (75000 * $request->total_passengers * $multiplier) : 0;
        $totalBaggagePrice = $request->baggage ? (150000 * $request->total_passengers * $multiplier) : 0;

        $grandTotal = $totalTicketPrice + $totalInsurancePrice + $totalBaggagePrice;

        DB::beginTransaction();

        try {
            $bookingCode = 'EAS-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            $booking = Booking::create([
                'user_id'          => Auth::id(),
                'booking_code'     => $bookingCode,
                'contact_name'     => $request->contact_name,   // Tambahkan ini
                'contact_email'    => $request->contact_email,  // Tambahkan ini
                'contact_phone'    => $request->contact_phone,  // Tambahkan ini
                'trip_type'        => $request->trip_type,
                'flight_id'        => $flight->id,
                'return_flight_id' => $returnFlight ? $returnFlight->id : null,
                'insurance_price'  => $totalInsurancePrice,
                'baggage_price'    => $totalBaggagePrice,
                'total_price'      => $grandTotal,
                'payment_status'   => 'Pending Payment',
                'order_status'     => 'Pending Payment',
            ]);

            foreach ($request->passengers as $index => $passengerData) {
                $ktpPath = null;
                $passportPath = null;

                if ($request->hasFile("passengers.{$index}.ktp_file")) {
                    $uploadedFile = $request->file("passengers.{$index}.ktp_file");
                    $ktpName = 'ktp_' . Str::random(24) . '.' . $uploadedFile->getClientOriginalExtension();
                    $ktpPath = $uploadedFile->storeAs('documents/ktp', $ktpName, 'private');
                }

                if ($request->hasFile("passengers.{$index}.passport_file")) {
                    $uploadedFile = $request->file("passengers.{$index}.passport_file");
                    $passportName = 'passport_' . Str::random(24) . '.' . $uploadedFile->getClientOriginalExtension();
                    $passportPath = $uploadedFile->storeAs('documents/passport', $passportName, 'private');
                }

                Passenger::create([
                    'booking_id'      => $booking->id,
                    'type'            => $passengerData['type'] ?? 'adult',
                    'full_name'       => $passengerData['full_name'],
                    'ktp_number'      => $passengerData['ktp_number'],
                    'passport_number' => $passengerData['passport_number'],
                    'ktp_path'        => $ktpPath,
                    'passport_path'   => $passportPath,
                    'dob'             => $passengerData['dob'],
                    'nationality'     => $passengerData['nationality'],
                    'phone_emergency' => $passengerData['phone_emergency'] ?? null,
                ]);
            }

            DB::commit();
            return redirect()->route('checkout.review', $booking->id);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan sistem saat mengamankan tiket: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan Form Input Data Penumpang & Pemesan
     */
    public function checkoutForm(Request $request)
    {
        $flightId = $request->query('flight_id');
        $returnFlightId = $request->query('return_flight_id');

        $totalPassengers = $request->query('total_passengers', 1);
        $tripType = $request->query('trip_type', 'one_way');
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
                return response()->json(['error' => $e->getMessage()], 500);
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
                    'first_name' => 'EASILY TRAVEL FLY', // (Atau $booking->user->name sesuai kemauan klien)
                    'email'      => $booking->user->email,
                    'phone'      => $booking->contact_phone, // Tambahkan baris ini!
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
                return response()->json(['error' => $e->getMessage()], 500);
            }
        }
    }
}
