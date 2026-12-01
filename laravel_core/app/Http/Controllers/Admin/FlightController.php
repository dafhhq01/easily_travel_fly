<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'airline_id'           => 'required|exists:airlines,id',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id'   => 'required|exists:airports,id',
            'flight_number'        => 'required|string|max:20',
            'airplane_name'        => 'required|string|max:50',
            'available_seats'      => 'required|integer|min:0',
            'departure_time'       => 'required|date',
            'arrival_time'         => 'required|date|after:departure_time',
            'class'                => 'required|string',
            'price'                => 'required|numeric|min:0',
            'status'               => 'nullable|in:active,inactive,archived',
            'repeat_days'          => 'nullable|integer|min:1|max:60',
        ], [
            'arrival_time.after' => 'Waktu Tiba tidak logis! Jam atau tanggal tiba harus lebih akhir daripada Waktu Berangkat (periksa kembali AM/PM atau format jam 24-jam Anda).',
            'price.numeric'      => 'Harga tiket hanya boleh berupa angka tanpa simbol titik atau koma (Contoh benar: 1250000).',
        ]);

        // Bandara asal dan tujuan harus berbeda
        if ($validated['departure_airport_id'] === $validated['arrival_airport_id']) {
            return back()->withErrors(['arrival_airport_id' => 'Bandara tujuan harus berbeda dari bandara keberangkatan.'])->withInput();
        }

        $status = $validated['status'] ?? Flight::STATUS_ACTIVE;

        // Ambil angka pengulangan hari (Default: 1 hari)
        $repeatDays = (int) ($validated['repeat_days'] ?? 1);

        // Hapus repeat_days dari array agar tidak menyebabkan error Mass Assignment SQL
        unset($validated['repeat_days'], $validated['status']);

        // Buat jadwal massal secara transaksional (P1-12: tidak tersimpan sebagian)
        return DB::transaction(function () use ($validated, $status, $repeatDays, $request) {
            $created = 0;
            for ($i = 0; $i < $repeatDays; $i++) {
                $flightData = $validated;
                $flightData['status'] = $status;

                $flightData['departure_time'] = \Carbon\Carbon::parse($request->departure_time)->addDays($i);
                $flightData['arrival_time']   = \Carbon\Carbon::parse($request->arrival_time)->addDays($i);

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
     * Flight yang sudah memiliki booking/hold tidak boleh diubah atribut
     * perjalanannya (rute, maskapai, kelas, waktu, kapasitas di bawah terpesan)
     * melalui CRUD admin biasa (P0-8).
     */
    public function update(Request $request, $id)
    {
        $flight = Flight::findOrFail($id);

        $locked = $flight->isLockedByBookings();

        $rules = [
            'airline_id'           => 'required|exists:airlines,id',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id'   => 'required|exists:airports,id',
            'flight_number'        => 'required|string|max:20',
            'airplane_name'        => 'required|string|max:50',
            'available_seats'      => 'required|integer|min:0',
            'departure_time'       => 'required|date',
            'arrival_time'         => 'required|date|after:departure_time',
            'class'                => 'required|string',
            'price'                => 'required|numeric|min:0',
        ];

        if ($locked) {
            // Jika terkena booking/hold, atribut perjalanan tidak boleh berubah.
            $rules['departure_airport_id'] = 'sometimes';
            $rules['arrival_airport_id']   = 'sometimes';
            $rules['flight_number']        = 'sometimes';
            $rules['class']                = 'sometimes';
            $rules['departure_time']       = 'sometimes';
            $rules['arrival_time']         = 'sometimes';
            $rules['airline_id']           = 'sometimes';
        }

        $validated = $request->validate($rules, [
            'arrival_time.after' => 'Waktu Tiba tidak logis.',
            'price.numeric'      => 'Harga tiket hanya boleh berupa angka.',
        ]);

        // Bandara asal dan tujuan harus berbeda
        $depId = $validated['departure_airport_id'] ?? $flight->departure_airport_id;
        $arrId = $validated['arrival_airport_id'] ?? $flight->arrival_airport_id;
        if ($depId === $arrId) {
            return back()->withErrors(['arrival_airport_id' => 'Bandara tujuan harus berbeda dari bandara keberangkatan.'])->withInput();
        }

        if ($locked) {
            // Hitung kursi yang sudah terpesan (booking + hold aktif)
            $bookedSeats = (int) $flight->bookings()->sum('total_passengers')
                + (int) $flight->seatHolds()->active()->sum('seats_held');

            $newSeats = (int) ($validated['available_seats'] ?? $flight->available_seats);
            if ($newSeats < $bookedSeats) {
                return back()->withErrors([
                    'available_seats' => "Kapasitas tidak boleh di bawah jumlah kursi yang sudah terpesan ({$bookedSeats} kursi).",
                ])->withInput();
            }

            // Blokir perubahan atribut perjalanan kecuali harga dan ketersediaan umum
            $journeyFields = ['airline_id', 'departure_airport_id', 'arrival_airport_id', 'flight_number', 'class', 'departure_time', 'arrival_time'];
            foreach ($journeyFields as $field) {
                if (array_key_exists($field, $validated) && $validated[$field] != $flight->{$field}) {
                    return back()->withErrors([
                        $field => 'Atribut perjalanan tidak dapat diubah pada penerbangan yang sudah memiliki booking atau hold aktif.',
                    ])->withInput();
                }
            }

            // Hanya izinkan ubah price, available_seats (di atas terpesan), is_available, airplane_name, status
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
}
