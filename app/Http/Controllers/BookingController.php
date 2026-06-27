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
use Midtrans\Config;
use Midtrans\Snap;

class BookingController extends Controller
{
    /**
     * Menyimpan data booking dan data penumpang massal ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi Input Data Pemesan & Array Penumpang
        $request->validate([
            'flight_id'               => 'required|exists:flights,id',
            'total_passengers'        => 'required|integer|min:1',
            'insurance'               => 'required|in:0,1',
            'baggage_price'           => 'required|integer',
            'contact_name'            => 'required|string|max:255',
            'contact_email'           => 'required|email|max:255',
            'contact_phone'           => 'required|string|max:20',
            'passengers'              => 'required|array|min:1',
            'passengers.*.full_name'  => 'required|string|max:255',
            'passengers.*.id_type'    => 'required|in:ktp,passport',
            'passengers.*.id_number'  => 'required|string|max:50',
            'passengers.*.dob'        => 'required|date',
            'passengers.*.nationality' => 'required|string|max:100',
            'passengers.*.phone_emergency' => 'nullable|string|max:20',
        ]);

        // 2. Ambil data penerbangan untuk menghitung ulang grand total secara aman di backend
        $flight = Flight::findOrFail($request->flight_id);
        $totalTicketPrice = $flight->price * $request->total_passengers;
        $totalInsurancePrice = $request->insurance ? (50000 * $request->total_passengers) : 0;
        $grandTotal = $totalTicketPrice + $totalInsurancePrice + $request->baggage_price;

        // 3. Bungkus dalam Database Transaction untuk keamanan data
        DB::beginTransaction();

        try {
            // Generate kode booking unik, contoh: EAS-20260625-AB12
            $bookingCode = 'EAS-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            // Buat record utama di tabel bookings
            $booking = Booking::create([
                'user_id'          => Auth::id(),
                'booking_code'     => $bookingCode,
                'trip_type'        => 'one_way', // Default sesuai form saat ini
                'flight_id'        => $flight->id,
                'total_price'      => $grandTotal,
                'payment_status'   => 'Pending Payment',
                'order_status'     => 'Pending Payment',
            ]);

            // Loop dan simpan seluruh data penumpang massal ke tabel passengers
            foreach ($request->passengers as $passengerData) {
                Passenger::create([
                    'booking_id'      => $booking->id,
                    'type'            => 'adult', // Bisa dikembangkan nanti berdasarkan tanggal lahir
                    'full_name'       => $passengerData['full_name'],
                    'id_type'         => $passengerData['id_type'],
                    'id_number'       => $passengerData['id_number'],
                    'dob'             => $passengerData['dob'],
                    'nationality'     => $passengerData['nationality'],
                    'phone_emergency' => $passengerData['phone_emergency'] ?? null,
                ]);
            }

            // Jika semua lancar, simpan permanen ke database
            DB::commit();

            // Oper ID booking ke halaman berikutnya (Halaman Review Order)
            return redirect()->route('checkout.review', $booking->id);
        } catch (\Exception $e) {
            // Jika ada yang gagal, batalkan semua inputan tabel di atas
            DB::rollBack();
            return back()->withErrors('Terjadi kesalahan sistem saat mengamankan tiket: ' . $e->getMessage())->withInput();
        }
    }


    /**
     * Menampilkan Form Input Data Penumpang & Pemesan
     */
    public function checkoutForm(Request $request)
    {
        // 1. Ambil data dari query string halaman detail
        $flightId = $request->query('flight_id');
        $totalPassengers = $request->query('total_passengers', 1);
        $hasInsurance = $request->query('insurance', 0);
        $baggagePrice = $request->query('baggage_price', 0);

        // 2. Ambil data penerbangan beserta relasinya
        $flight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($flightId);

        // 3. Hitung total harga sementara untuk ditampilkan di review samping
        $totalTicketPrice = $flight->price * $totalPassengers;
        $totalInsurancePrice = $hasInsurance ? (50000 * $totalPassengers) : 0;
        $totalBaggagePrice = $baggagePrice; // Asumsi harga total dari select box

        $grandTotal = $totalTicketPrice + $totalInsurancePrice + $totalBaggagePrice;

        return view('frontend.checkout', [
            'flight' => $flight,
            'totalPassengers' => $totalPassengers,
            'hasInsurance' => $hasInsurance,
            'baggagePrice' => $baggagePrice,
            'grandTotal' => $grandTotal
        ]);
    }

    /**
     * Menampilkan halaman review order sebelum pembayaran Midtrans
     */
    public function reviewOrder(int $id)
    {
        // Ambil data booking, pastikan hanya bisa dibuka oleh pemilik booking tersebut (Secure System)
        $booking = Booking::with(['flight.airline', 'flight.departureAirport', 'flight.arrivalAirport', 'passengers'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        return view('frontend.review', compact('booking'));
    }



    /**
     * Menghasilkan Snap Token dari Midtrans untuk Pembayaran
     */
    public function getSnapToken($id)
    {
        // 1. Ambil data booking beserta user-nya
        $booking = Booking::with(['user'])->where('user_id', auth()->id())->findOrFail($id);

        // 2. Jika booking sudah punya token, langsung kembalikan tanpa request ulang ke Midtrans
        if ($booking->midtrans_snap_token) {
            return response()->json(['token' => $booking->midtrans_snap_token]);
        }

        // 3. Konfigurasi SDK Midtrans menggunakan data dari .env
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', true);
        Config::$is3ds = env('MIDTRANS_IS_3DS', true);

        // 4. Susun Payload Transaksi sesuai dokumentasi Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $booking->booking_code, // Gunakan kode unik booking jastipmu
                'gross_amount' => (int) $booking->total_price,
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
            ],
            'expiry' => [
                'start_time' => date("Y-m-d H:i:s O"),
                'unit' => 'minutes',
                'duration' => 30 // Batas waktu bayar sesuai countdown blueprint Anda
            ]
        ];

        try {
            // 5. Minta token ke API Midtrans Snap
            $snapToken = Snap::getSnapToken($params);

            // 6. Simpan token dan order_id ke database agar tidak berubah-ubah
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
