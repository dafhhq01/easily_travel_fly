<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airport;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FlightController extends Controller
{
    /**
     * Menampilkan halaman utama.
     */
    public function index()
    {
        $airports = Airport::all();

        return view('frontend.welcome', compact('airports'));
    }

    /**
     * Menampilkan hasil pencarian penerbangan.
     */
    public function search(Request $request)
    {
        $request->validate([
            'departure_airport_id' => 'required|integer',
            'arrival_airport_id'   => 'required|integer',
            'departure_date'       => 'required|date',
            'total_passengers'     => 'required|integer|min:1',
            'trip_type'            => 'required|string',
        ]);

        $activeDate = $request->get('date', $request->departure_date);

        $now = Carbon::now('Asia/Jakarta');

        // Menentukan waktu acuan berdasarkan tanggal yang sedang dipilih pengguna.
        $referenceDateTime = $activeDate === $now->format('Y-m-d')
            ? $now
            : Carbon::parse($activeDate)->startOfDay();

        $departureAirport = Airport::findOrFail($request->departure_airport_id);
        $arrivalAirport   = Airport::findOrFail($request->arrival_airport_id);

        /*
        |--------------------------------------------------------------------------
        | Hasil pencarian utama
        |--------------------------------------------------------------------------
        */

        $query = Flight::with('airline')
            ->where('departure_airport_id', $request->departure_airport_id)
            ->where('arrival_airport_id', $request->arrival_airport_id)
            ->where('is_available', true)
            ->whereDate('departure_time', $activeDate);

        if ($activeDate === $now->format('Y-m-d')) {
            $query->where('departure_time', '>=', $referenceDateTime);
        }

        $flights = $query
            ->orderBy('departure_time')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Tab tanggal (7 hari)
        |--------------------------------------------------------------------------
        */

        $dateTabs = [];

        $startDate = Carbon::parse($request->departure_date);

        for ($i = 0; $i < 7; $i++) {

            $date = $startDate->copy()->addDays($i);

            $dateTabs[] = [
                'date_string' => $date->format('Y-m-d'),
                'day_name'    => $date->translatedFormat('D'),
                'day_number'  => $date->format('d'),
                'is_active'   => $date->format('Y-m-d') === $activeDate,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Rekomendasi penerbangan
        |--------------------------------------------------------------------------
        */

        $catalogFlights = collect();

        $catalogTitle = 'Eksplor Rute Maskapai Aktif Lainnya';

        // Jika hasil ditemukan, tampilkan rute alternatif.
        if ($flights->isNotEmpty()) {

            $catalogFlights = Flight::with([
                'airline',
                'departureAirport',
                'arrivalAirport'
            ])
                ->where('is_available', true)
                ->where('departure_time', '>=', $referenceDateTime)
                ->where(function ($query) use ($request) {
                    $query->where('departure_airport_id', '!=', $request->departure_airport_id)
                        ->orWhere('arrival_airport_id', '!=', $request->arrival_airport_id);
                })
                ->orderByRaw(
                    "ABS(TIMESTAMPDIFF(MINUTE, ?, departure_time))",
                    [$referenceDateTime]
                )
                ->take(6)
                ->get();
        }

        // Jika tidak ada hasil, cari jadwal berikutnya untuk rute yang sama.
        else {

            $catalogTitle = 'Penerbangan Berikutnya untuk Rute Ini';

            $catalogFlights = Flight::with([
                'airline',
                'departureAirport',
                'arrivalAirport'
            ])
                ->where('is_available', true)
                ->where('departure_airport_id', $request->departure_airport_id)
                ->where('arrival_airport_id', $request->arrival_airport_id)
                ->where('departure_time', '>', $referenceDateTime)
                ->orderBy('departure_time')
                ->take(6)
                ->get();

            // Jika memang tidak ada jadwal berikutnya,
            // tampilkan rute alternatif.
            if ($catalogFlights->isEmpty()) {

                $catalogTitle = 'Eksplor Rute Maskapai Aktif Lainnya';

                $catalogFlights = Flight::with([
                    'airline',
                    'departureAirport',
                    'arrivalAirport'
                ])
                    ->where('is_available', true)
                    ->where('departure_time', '>=', $referenceDateTime)
                    ->where(function ($query) use ($request) {
                        $query->where('departure_airport_id', '!=', $request->departure_airport_id)
                            ->orWhere('arrival_airport_id', '!=', $request->arrival_airport_id);
                    })
                    ->orderByRaw(
                        "ABS(TIMESTAMPDIFF(MINUTE, ?, departure_time))",
                        [$referenceDateTime]
                    )
                    ->take(6)
                    ->get();
            }
        }

        return view('frontend.search-results', [
            'flights'          => $flights,
            'departureAirport' => $departureAirport,
            'arrivalAirport'   => $arrivalAirport,
            'departureDate'    => $activeDate,
            'totalPassengers'  => $request->total_passengers,
            'tripType'         => $request->trip_type,
            'dateTabs'         => $dateTabs,
            'catalogFlights'   => $catalogFlights,
            'catalogTitle'     => $catalogTitle,
        ]);
    }

    /**
     * Menampilkan detail penerbangan.
     */
    public function show(Request $request, $id)
    {
        $flight = Flight::with([
            'airline',
            'departureAirport',
            'arrivalAirport'
        ])->findOrFail($id);

        $tripType = $request->query('trip_type', 'one_way');

        return view('frontend.detail', compact('flight', 'tripType'));
    }
}
