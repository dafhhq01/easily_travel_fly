<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFlightRequest;
use App\Http\Requests\UpdateFlightRequest;
use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tangkap parameter tab dari URL (Default: 'active')
        $tab = $request->query('tab', 'active');

        // 2. Siapkan query dasar dengan relasinya
        $query = Flight::with(['airline', 'departureAirport', 'arrivalAirport']);

        // 3. Filter berdasarkan waktu keberangkatan (Tab Katalog / Riwayat)
        if ($tab === 'expired') {
            $query->where('departure_time', '<', now())->orderBy('departure_time', 'desc');
        } else {
            $query->where('departure_time', '>=', now())->orderBy('departure_time', 'asc');
        }

        // ==========================================
        // 🌟 MULAI BLOK FITUR SEARCH & FILTER 🌟
        // ==========================================

        // A. Pencarian (Search No. Penerbangan / Kota / Kode IATA)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'LIKE', "%{$search}%")
                    ->orWhereHas('departureAirport', function ($a) use ($search) {
                        // Catatan: Sesuaikan 'city_name' dengan nama kolom asli di tabel airports Anda (misal: 'city' atau 'name')
                        $a->where('city_name', 'LIKE', "%{$search}%")
                            ->orWhere('iata_code', 'LIKE', "%{$search}%");
                    })
                    ->orWhereHas('arrivalAirport', function ($a) use ($search) {
                        $a->where('city_name', 'LIKE', "%{$search}%")
                            ->orWhere('iata_code', 'LIKE', "%{$search}%");
                    });
            });
        }

        // B. Filter Maskapai
        if ($request->filled('filter_airline')) {
            $query->where('airline_id', $request->filter_airline);
        }

        // C. Filter Kelas
        if ($request->filled('filter_class')) {
            $query->where('class', $request->filter_class);
        }

        // D. Filter Tanggal Keberangkatan
        if ($request->filled('filter_date')) {
            $query->whereDate('departure_time', $request->filter_date);
        }

        // ==========================================
        // 🌟 AKHIR BLOK FITUR SEARCH & FILTER 🌟
        // ==========================================

        // E. Filter status master data (Aktif / Nonaktif / Arsip) (P1-11)
        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        }

        // 4. Eksekusi query dengan Pagination (SANGAT PENTING UNTUK DATA BESAR)
        // Menggantikan $query->get(); menjadi paginate(25) untuk membagi 25 data per halaman
        $flights = $query->paginate(25);

        // 5. Ambil data pendukung untuk form tambah/edit & dropdown filter
        // Ditambahkan orderBy agar list di dropdown berurutan secara alfabetis dan rapi
        $airlines = Airline::orderBy('name', 'asc')->get();
        $airports = Airport::orderBy('airport_name', 'asc')->get();

        // 6. Kirimkan semua variabel ke view blade
        return view('admin.flights.index', compact('flights', 'airlines', 'airports', 'tab'));
    }

    public function store(StoreFlightRequest $request)
    {
        $validated = $request->validated();
        $idempotencyKey = $validated['idempotency_key'] ?? null;

        // Idempotency: jika kunci idempotensi untuk batch ini sudah dipakai
        // sebelumnya, jangan membuat duplikasi jadwal (submit ulang aman).
        if ($idempotencyKey && Flight::where('idempotency_key', 'like', $idempotencyKey.'%')->exists()) {
            return back()->with('success', 'Jadwal batch ini sudah terbit sebelumnya (idempotensi).');
        }

        // Bandara asal dan tujuan harus berbeda.
        if ($validated['departure_airport_id'] === $validated['arrival_airport_id']) {
            return back()->withErrors(['arrival_airport_id' => 'Bandara tujuan harus berbeda dari bandara keberangkatan.'])->withInput();
        }

        $status = $validated['status'] ?? Flight::STATUS_ACTIVE;
        $repeatDays = (int) ($validated['repeat_days'] ?? 1);
        $baseDep = \Carbon\Carbon::parse($validated['departure_time']);
        $baseArr = \Carbon\Carbon::parse($validated['arrival_time']);
        $flightNumber = strtoupper(trim($validated['flight_number']));

        // Validasi seluruh batch di awal: duplikasi dalam batch dan terhadap
        // kombinasi rute + nomor + waktu + kelas yang sudah ada di database.
        for ($i = 0; $i < $repeatDays; $i++) {
            $dep = $baseDep->copy()->addDays($i);
            $arr = $baseArr->copy()->addDays($i);
            $batchKey = $validated['departure_airport_id'].'|'.$validated['arrival_airport_id'].'|'.$flightNumber.'|'.$dep->format('Y-m-d H:i:s').'|'.$validated['class'];

            if (Flight::where('departure_airport_id', $validated['departure_airport_id'])
                ->where('arrival_airport_id', $validated['arrival_airport_id'])
                ->where('flight_number', $flightNumber)
                ->where('departure_time', $dep->format('Y-m-d H:i:s'))
                ->where('class', $validated['class'])
                ->exists()) {
                return back()->withErrors([
                    'flight_number' => "Jadwal sudah ada untuk kombinasi rute, nomor penerbangan, waktu, dan kelas yang sama (hari ke-".($i+1).").",
                ])->withInput();
            }
        }

        unset($validated['repeat_days'], $validated['idempotency_key'], $validated['status']);

        // Buat jadwal massal secara atomik dalam satu transaksi (P1-12).
        return DB::transaction(function () use ($validated, $status, $repeatDays, $baseDep, $baseArr, $flightNumber, $idempotencyKey) {
            $created = 0;
            for ($i = 0; $i < $repeatDays; $i++) {
                $flightData = $validated;
                $flightData['flight_number'] = $flightNumber;
                $flightData['status'] = $status;
                $flightData['departure_time'] = $baseDep->copy()->addDays($i);
                $flightData['arrival_time']   = $baseArr->copy()->addDays($i);
                if ($idempotencyKey) {
                    $flightData['idempotency_key'] = $idempotencyKey.'-'.$i;
                }

                Flight::create($flightData);
                $created++;
            }

            return back()->with("success", "Berhasil menerbitkan {$created} jadwal penerbangan!");
        });
    }

    /**
     * Menampilkan halaman form edit penerbangan & harga
     */
    public function edit($id)
    {
        $flight = Flight::findOrFail($id);
        $airlines = Airline::all();
        $airports = Airport::all();

        return view('admin.flights.edit', compact('flight', 'airlines', 'airports'));
    }

    /**
     * Memproses pembaruan data jadwal & harga ke database.
     *
     * Hanya data yang telah divalidasi (UpdateFlightRequest) yang disimpan;
     * $request->all() tidak lagi digunakan langsung (P1-6).
     *
     * Flight yang sudah memiliki booking/hold tidak boleh diubah atribut
     * perjalanannya (rute, maskapai, kelas, waktu, kapasitas di bawah terpesan)
     * melalui CRUD admin biasa (P0-8 & P1-6).
     */
    public function update(UpdateFlightRequest $request, $id)
    {
        $flight = Flight::findOrFail($id);

        $validated = $request->validated();
        $locked = $flight->isLockedByBookings();

        if ($locked) {
            // Bandara asal dan tujuan harus berbeda (berdasarkan nilai yang
            // akan disimpan, fallback ke data flight saat ini).
            $depId = $validated['departure_airport_id'] ?? $flight->departure_airport_id;
            $arrId = $validated['arrival_airport_id'] ?? $flight->arrival_airport_id;
            if ($depId === $arrId) {
                return back()->withErrors(['arrival_airport_id' => 'Bandara tujuan harus berbeda dari bandara keberangkatan.'])->withInput();
            }

            // Hitung kursi yang sudah terpesan (booking + hold aktif)
            $bookedSeats = (int) $flight->bookings()->sum('total_passengers')
                + (int) $flight->seatHolds()->active()->sum('seats_held');

            $newSeats = (int) ($validated['available_seats'] ?? $flight->available_seats);
            if ($newSeats < $bookedSeats) {
                return back()->withErrors([
                    'available_seats' => "Kapasitas tidak boleh di bawah jumlah kursi yang sudah terpesan ({$bookedSeats} kursi).",
                ])->withInput();
            }

            // Blokir perubahan atribut perjalanan kecuali harga dan
            // ketersediaan umum (P0-8 / P1-6).
            $journeyFields = ['airline_id', 'departure_airport_id', 'arrival_airport_id', 'flight_number', 'class', 'departure_time', 'arrival_time'];
            foreach ($journeyFields as $field) {
                if (array_key_exists($field, $validated) && (string) $validated[$field] != (string) $flight->{$field}) {
                    return back()->withErrors([
                        $field => 'Atribut perjalanan tidak dapat diubah pada penerbangan yang sudah memiliki booking atau hold aktif.',
                    ])->withInput();
                }
            }

            // Hanya izinkan ubah price, available_seats (di atas terpesan),
            // is_available, airplane_name, status.
            $allowedUpdateFields = ['price', 'available_seats', 'is_available', 'airplane_name', 'status', 'luggage_capacity'];
            $updateData = array_intersect_key($validated, array_flip($allowedUpdateFields));
        } else {
            $updateData = $validated;
        }

        $flight->update($updateData);

        return redirect()->route('admin.flights.index')->with('success', 'Jadwal penerbangan dan harga berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $flight = Flight::findOrFail($id);

        // Tolak penghapusan fisik jika flight masih memiliki booking/hold aktif
        // agar histori transaksi tidak hilang secara cascade (P0-7).
        if ($flight->isLockedByBookings()) {
            return back()->withErrors('Penerbangan tidak dapat dihapus karena sudah memiliki booking atau seat hold aktif. Nonaktifkan atau arsipkan penerbangan ini sebagai gantinya.');
        }

        $flight->delete();
        return back()->with('success', 'Jadwal penerbangan berhasil dihapus!');
    }

    /**
     * Menonaktifkan jadwal penerbangan (tidak dapat dipesan, tetap tersimpan).
     */
    public function nonaktifkan($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->update(['status' => Flight::STATUS_INACTIVE, 'is_available' => false]);

        return back()->with('success', 'Jadwal penerbangan '.$flight->flight_number.' telah dinonaktifkan.');
    }

    /**
     * Mengarsipkan jadwal penerbangan (referensi histori tetap utuh).
     */
    public function arsipkan($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->update(['status' => Flight::STATUS_ARCHIVED, 'is_available' => false]);

        return back()->with('success', 'Jadwal penerbangan '.$flight->flight_number.' telah diarsipkan.');
    }

    /**
     * Memulihkan jadwal penerbangan ke status aktif.
     */
    public function pulihkan($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->update(['status' => Flight::STATUS_ACTIVE, 'is_available' => true]);

        return back()->with('success', 'Jadwal penerbangan '.$flight->flight_number.' telah dipulihkan.');
    }

    /**
     * Jumlah booking dan seat hold yang terkait dengan penerbangan ini.
     */
    public function dependencyCount($id)
    {
        $flight = Flight::findOrFail($id);
        return response()->json([
            'bookings' => $flight->bookings()->count(),
            'return_bookings' => $flight->returnBookings()->count(),
            'active_holds' => $flight->seatHolds()->active()->count(),
        ]);
    }
}
