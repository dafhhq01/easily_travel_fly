<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airport;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    /**
     * Menampilkan Halaman Utama (Landing Page) dengan Form Pencarian
     */
    public function index()
    {
        // Mengambil semua data bandara untuk dropdown form pencarian dinamis
        $airports = Airport::all();

        return view('frontend.welcome', compact('airports'));
    }

    /**
     * Menampilkan Hasil Pencarian Penerbangan berdasarkan Filter
     */
    /**
     * Menampilkan Hasil Pencarian Penerbangan berdasarkan Filter + Realtime Bioskop Catalog
     */
    public function search(Request $request)
    {
        // 1. Validasi input query pencarian
        $request->validate([
            'departure_airport_id' => 'required|integer',
            'arrival_airport_id'   => 'required|integer',
            'departure_date'       => 'required|date',
            'total_passengers'     => 'required|integer|min:1',
            'trip_type'            => 'required|string'
        ]);

        // LOGIKA DUKUNGAN: Ambil tanggal aktif dari request (bisa dari form awal atau dari tab bioskop yang diklik)
        $activeDate = $request->get('date', $request->departure_date);

        // 2. Ambil data bandara asal dan tujuan untuk info di halaman hasil
        $departureAirport = Airport::findOrFail($request->departure_airport_id);
        $arrivalAirport = Airport::findOrFail($request->arrival_airport_id);

        // 3. Query pencarian UTAMA ke tabel flights (membaca $activeDate agar fleksibel mengikuti tab)
        $flights = Flight::with(['airline'])
            ->where('departure_airport_id', $request->departure_airport_id)
            ->where('arrival_airport_id', $request->arrival_airport_id)
            ->where('is_available', true)
            ->where('departure_time', '>=', now()) // ← Ambil yang jam terbangnya masih di depan
            ->whereDate('departure_time', $activeDate)
            ->get();

        // ========================================================
        // IMPLEMENTASI TAMBAHAN BARU: LOGIKA BIOSKOP STYLE & DYNAMIC CATALOG
        // ========================================================

        // A. Generate data 7 hari ke depan secara otomatis dari basis pencarian awal
        $dateTabs = [];
        $startDate = \Carbon\Carbon::parse($request->departure_date); // Mulai dari tanggal yang dicari user

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $dateTabs[] = [
                'date_string' => $date->format('Y-m-d'),
                'day_name'    => $date->translatedFormat('D'), // Sen, Sel, Rab, dsb.
                'day_number'  => $date->format('d'),           // 01, 02, dsb.
                'is_active'   => $date->format('Y-m-d') === $activeDate
            ];
        }

        // B. Ambil alternatif katalog penerbangan realtime valid dari database
        // Jika penerbangan utama kosong, ini akan otomatis menjadi penolong katalog di bawahnya
        $catalogFlights = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])
            ->where('is_available', true)
            ->where('departure_time', '>=', now()) // ← MENCEGAH TIKET KADALUARSA/KELEWAT NONGOL
            ->where(function ($query) use ($request) {
                $query->where('departure_airport_id', '!=', $request->departure_airport_id)
                    ->orWhere('arrival_airport_id', '!=', $request->arrival_airport_id);
            })
            ->latest()
            ->take(6)
            ->get();

        // 4. Kirim data lengkap ke view hasil pencarian
        return view('frontend.search-results', [
            'flights'          => $flights,
            'departureAirport' => $departureAirport,
            'arrivalAirport'   => $arrivalAirport,
            'departureDate'    => $activeDate, // Menggunakan tanggal aktif yang dipilih
            'totalPassengers'  => $request->total_passengers,
            'tripType'         => $request->trip_type,
            'dateTabs'         => $dateTabs,         // Lempar data tab bioskop
            'catalogFlights'   => $catalogFlights   // Lempar data katalog asli DB
        ]);
    }

    /**
     * Menampilkan Detail Penerbangan & Opsi Add-on sebelum Checkout
     */
    public function show($id)
    {
        // Mengambil detail penerbangan beserta maskapai dan relasi lainnya
        $flight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($id);

        return view('frontend.detail', compact('flight'));
    }
}
