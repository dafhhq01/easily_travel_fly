<?php

namespace App\Http\Controllers;

use App\Models\Flight;
use App\Models\Airport;
use App\Models\Airline;
use Illuminate\Http\Request;
use Carbon\Carbon;

class FlightController extends Controller
{
    public function index()
    {
        $airports = Airport::all();

        // 1. Ambil default keberangkatan (misal Jakarta) dan kedatangan
        $defaultDeparture = Airport::where('iata_code', 'CGK')->first();
        $defaultArrival = Airport::where('iata_code', 'DPS')->first();

        // Fallback ke bandara pertama yang tersedia agar halaman tidak error
        // saat data master bandara belum diisi.
        if (!$defaultDeparture) {
            $defaultDeparture = Airport::first();
        }
        if (!$defaultArrival) {
            $defaultArrival = Airport::first();
        }

        // 2. Waktu saat ini untuk memastikan kita hanya mengambil penerbangan yang belum berangkat
        $now = Carbon::now('Asia/Jakarta');

        // --- TAMBAHAN BARU UNTUK SECTION DESTINASI POPULER ---

        // 3. Ambil semua bandara/destinasi yang di-set "Populer" oleh admin,
        // (Kecualikan bandara keberangkatan default agar tidak mencari tiket Jakarta ke Jakarta)
        $popularDestinations = Airport::where('is_popular', true)
            ->where('id', '!=', $defaultDeparture->id ?? 0)
            ->get();

        // 4. Looping untuk mencari harga termurah (real-time) ke setiap destinasi populer
        foreach ($popularDestinations as $destination) {

            // Buat base query pencarian tiket dari CGK ke destinasi populer ini
            $baseQuery = Flight::where('departure_airport_id', $defaultDeparture->id)
                ->where('arrival_airport_id', $destination->id)
                ->where('is_available', true)
                ->where('departure_time', '>', $now);

            // Gunakan `clone` agar base query tidak tertimpa saat mencari per kelas
            // Hasilnya akan berupa integer (harga termurah) atau null (jika tiket kosong)
            $destination->lowest_economy = (clone $baseQuery)->where('class', 'Ekonomi')->min('price');
            $destination->lowest_business = (clone $baseQuery)->where('class', 'Business')->min('price');
            $destination->lowest_first = (clone $baseQuery)->where('class', 'First Class')->min('price');

            // Format ID negara untuk tampilan di card (misal "JP" untuk Jepang, "AE" untuk Uni Emirat Arab)
            // Ini asumsi sederhana, kamu bisa sesuaikan logic-nya jika punya tabel negara sendiri
            $destination->country_code = strtoupper(substr($destination->country, 0, 2));
        }
        // -----------------------------------------------------


        // AMBIL DATA MASKAPAI AKTIF
        $airlines = Airline::where('is_active', true)->get();

        return view('frontend.welcome', compact(
            'airports',
            'defaultDeparture',
            'defaultArrival',
            'popularDestinations',
            'airlines'
        ));
    }

    public function search(Request $request)
    {
        // 1. Cek apakah ini tahap memilih tiket pulang
        $isReturnFlight = $request->has('outbound_id') && $request->outbound_id != null;

        // --- SOLUSI ANTI-KETAHAN (AUTO-CORRECT TANGGAL SEBELUM VALIDASI) ---
        // Jika user di Tahap 1 mengklik tanggal berangkat (misal tgl 16) yang melewati tanggal pulang awal (tgl 15),
        // otomatis samakan/undurkan tanggal pulangnya di memori request agar validasi Laravel tidak melempar balik.
        if (!$isReturnFlight && $request->filled('return_date') && $request->return_date < $request->departure_date) {
            $request->merge(['return_date' => $request->departure_date]);
        }

        // Jika sedang di Tahap 2 (pilih pulang), pastikan return_date selalu sinkron dengan tanggal yang diklik di slider
        if ($isReturnFlight && $request->filled('departure_date')) {
            $request->merge(['return_date' => $request->departure_date]);
        }
        // --------------------------------------------------------------------

        // 2. Validasi dari Laravel (Sekarang dijamin tidak akan gagal karena sudah dikoreksi di atas)
        $request->validate([
            'departure_airport_id' => 'required|integer',
            'arrival_airport_id'   => 'required|integer',
            'departure_date'       => 'required|date',
            'trip_type'            => 'required|in:one_way,round_trip,multi_city',
            'return_date'          => $isReturnFlight
                ? 'nullable|date'
                : 'nullable|required_if:trip_type,round_trip|date|after_or_equal:departure_date',

            'leg2_departure_id'    => 'nullable|required_if:trip_type,multi_city|exists:airports,id',
            'leg2_arrival_id'      => 'nullable|required_if:trip_type,multi_city|exists:airports,id|different:leg2_departure_id',
            'leg2_date'            => 'nullable|required_if:trip_type,multi_city|date|after_or_equal:departure_date',
            'adults'               => 'required|integer|min:1',
            'children'             => 'required|integer|min:0',
            'infants'              => 'required|integer|min:0',
            'flight_class'         => 'required|string',
            'promo_code'           => 'nullable|string',
            'outbound_id'          => 'nullable|integer'
        ]);

        $activeDate = $request->get('date', $request->departure_date);
        $now = Carbon::now('Asia/Jakarta');

        $referenceDateTime = $activeDate === $now->format('Y-m-d')
            ? $now
            : Carbon::parse($activeDate)->startOfDay();

        $departureAirport = Airport::findOrFail($request->departure_airport_id);
        $arrivalAirport   = Airport::findOrFail($request->arrival_airport_id);

        $seatsRequired = $request->adults + $request->children;

        // Pencarian Utama
        $query = Flight::with('airline')
            ->where('departure_airport_id', $request->departure_airport_id)
            ->where('arrival_airport_id', $request->arrival_airport_id)
            ->where('is_available', true)
            ->where('class', $request->flight_class)
            ->where('available_seats', '>=', $seatsRequired)
            ->whereDate('departure_time', $activeDate);

        if ($activeDate === $now->format('Y-m-d')) {
            $query->where('departure_time', '>=', $referenceDateTime);
        }

        $flights = $query->orderBy('price')->get();

        // Tab Tanggal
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

        // Rekomendasi
        $catalogFlights = collect();
        $catalogTitle = 'Eksplor Rute Maskapai Aktif Lainnya';

        if ($flights->isNotEmpty()) {
            $catalogFlights = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])
                ->where('is_available', true)
                ->where('departure_time', '>=', $referenceDateTime)
                ->where('class', $request->flight_class)
                ->where(function ($query) use ($request) {
                    $query->where('departure_airport_id', '!=', $request->departure_airport_id)
                        ->orWhere('arrival_airport_id', '!=', $request->arrival_airport_id);
                })
                ->orderByRaw("ABS(TIMESTAMPDIFF(MINUTE, ?, departure_time))", [$referenceDateTime])
                ->take(6)->get();
        } else {
            $catalogTitle = 'Penerbangan Berikutnya untuk Rute & Kelas Ini';
            $catalogFlights = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])
                ->where('is_available', true)
                ->where('departure_airport_id', $request->departure_airport_id)
                ->where('arrival_airport_id', $request->arrival_airport_id)
                ->where('class', $request->flight_class)
                ->where('available_seats', '>=', $seatsRequired)
                ->where('departure_time', '>', $referenceDateTime)
                ->orderBy('departure_time')
                ->take(6)->get();

            if ($catalogFlights->isEmpty()) {
                $catalogTitle = 'Eksplor Rute Maskapai Aktif Lainnya';
                $catalogFlights = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])
                    ->where('is_available', true)
                    ->where('departure_time', '>=', $referenceDateTime)
                    ->orderByRaw("ABS(TIMESTAMPDIFF(MINUTE, ?, departure_time))", [$referenceDateTime])
                    ->take(6)->get();
            }
        }

        return view('frontend.search-results', [
            'flights'          => $flights,
            'departureAirport' => $departureAirport,
            'arrivalAirport'   => $arrivalAirport,
            'departureDate'    => $activeDate,
            'returnDate'       => $request->return_date,
            'tripType'         => $request->trip_type,
            'adults'           => $request->adults,
            'children'         => $request->children,
            'infants'          => $request->infants,
            'flightClass'      => $request->flight_class,
            'promoCode'        => $request->promo_code,
            'dateTabs'         => $dateTabs,
            'catalogFlights'   => $catalogFlights,
            'catalogTitle'     => $catalogTitle,
            'isReturnFlight'   => $isReturnFlight, // Kirim status ke view
            'outboundId'       => $request->outbound_id // Kirim ID tiket pergi ke view
        ]);
    }

    public function airlineFlights($id)
    {
        $airline = Airline::where('is_active', true)->findOrFail($id);
        $now = Carbon::now('Asia/Jakarta');

        $routeGroups = Flight::with(['departureAirport', 'arrivalAirport'])
            ->where('airline_id', $airline->id)
            ->where('is_available', true)
            ->where('available_seats', '>', 0)
            ->where('departure_time', '>', $now)
            ->get()
            ->groupBy(function (Flight $flight) {
                return $flight->departure_airport_id . '-' . $flight->arrival_airport_id;
            })
            ->sortByDesc(function ($routeFlights) {
                return $routeFlights->count();
            })
            ->take(4);

        $flights = $routeGroups
            ->map(function ($routeFlights) {
                return $routeFlights
                    ->sortBy(function (Flight $flight) {
                        return [$flight->price, $flight->departure_time];
                    })
                    ->first();
            })
            ->values();

        return response()->json([
            'airline' => [
                'name' => $airline->name,
                'logo_url' => $airline->logo_path
                    ? asset('storage/' . $airline->logo_path)
                    : null,
            ],
            'flights' => $flights->map(function (Flight $flight) {
                return [
                    'id' => $flight->id,
                    'flight_number' => $flight->flight_number,
                    'departure_airport' => [
                        'iata_code' => $flight->departureAirport->iata_code,
                        'city_name' => $flight->departureAirport->city_name,
                    ],
                    'arrival_airport' => [
                        'iata_code' => $flight->arrivalAirport->iata_code,
                        'city_name' => $flight->arrivalAirport->city_name,
                    ],
                    'departure_time' => Carbon::parse($flight->departure_time)
                        ->timezone('Asia/Jakarta')
                        ->format('H:i'),
                    'price' => (float) $flight->price,
                    'class' => $flight->class,
                ];
            }),
        ]);
    }

    public function airlineFlightsPage(Request $request, $id)
    {
        $airline = Airline::where('is_active', true)->findOrFail($id);
        $now = Carbon::now('Asia/Jakarta');
        $today = $now->copy()->startOfDay();
        $request->validate([
            'date' => 'nullable|date',
        ]);
        $selectedDate = $request->query('date', $today->format('Y-m-d'));
        $selectedDate = Carbon::parse($selectedDate)->format('Y-m-d');

        if (Carbon::parse($selectedDate)->lt($today)) {
            $selectedDate = $today->format('Y-m-d');
        }

        $dateTabs = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $today->copy()->addDays($i);
            $dateTabs[] = [
                'date_string' => $date->format('Y-m-d'),
                'day_name' => $date->translatedFormat('D'),
                'day_number' => $date->format('d'),
                'is_active' => $date->format('Y-m-d') === $selectedDate,
            ];
        }

        $flights = Flight::with(['departureAirport', 'arrivalAirport'])
            ->where('airline_id', $airline->id)
            ->where('is_available', true)
            ->where('available_seats', '>', 0)
            ->whereDate('departure_time', $selectedDate)
            ->when($selectedDate === $today->format('Y-m-d'), function ($query) use ($now) {
                $query->where('departure_time', '>=', $now);
            })
            ->orderBy('departure_time')
            ->orderBy('price')
            ->get();

        return view('frontend.airline-flights', compact('airline', 'flights', 'dateTabs', 'selectedDate'));
    }

    public function show(Request $request, $id)
    {
        // 1. Ambil Tiket Pergi
        $flight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($id);

        // 2. Cek & Ambil Tiket Pulang (Jika Ada)
        $returnFlight = null;
        if ($request->has('return_flight_id') && $request->return_flight_id != null) {
            $returnFlight = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->findOrFail($request->return_flight_id);
        }

        $tripData = [
            'trip_type'   => $request->query('trip_type', 'one_way'),
            'return_date' => $request->query('return_date'),
            'adults'      => $request->query('adults', 1),
            'children'    => $request->query('children', 0),
            'infants'     => $request->query('infants', 0),
            'flight_class' => $request->query('flight_class', 'Ekonomi'),
            'promo_code'  => $request->query('promo_code'),
        ];

        // Lempar dua tiket (Pergi & Pulang) ke halaman detail
        return view('frontend.detail', compact('flight', 'returnFlight', 'tripData'));
    }
}
