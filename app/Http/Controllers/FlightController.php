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

        // 2. Ambil data bandara asal dan tujuan untuk info di halaman hasil
        $departureAirport = Airport::findOrFail($request->departure_airport_id);
        $arrivalAirport = Airport::findOrFail($request->arrival_airport_id);

        // 3. Query pencarian ke tabel flights dengan relasi 'airline'
        $flights = Flight::with(['airline'])
            ->where('departure_airport_id', $request->departure_airport_id)
            ->where('arrival_airport_id', $request->arrival_airport_id)
            ->whereDate('departure_time', $request->departure_date)
            ->get();

        // 4. Kirim data ke view hasil pencarian
        return view('frontend.search-results', [
            'flights'          => $flights,
            'departureAirport' => $departureAirport,
            'arrivalAirport'   => $arrivalAirport,
            'departureDate'    => $request->departure_date,
            'totalPassengers'  => $request->total_passengers,
            'tripType'         => $request->trip_type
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