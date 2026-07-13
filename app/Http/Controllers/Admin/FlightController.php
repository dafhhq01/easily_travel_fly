<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        // 1. Tangkap parameter tab dari URL (Default: 'active')
        $tab = $request->query('tab', 'active');

        // 2. Siapkan query dasar dengan relasinya
        $query = Flight::with(['airline', 'departureAirport', 'arrivalAirport']);

        // 3. Filter berdasarkan waktu keberangkatan (Solusi 3: Filter Kedaluwarsa)
        if ($tab === 'expired') {
            $query->where('departure_time', '<', now())->orderBy('departure_time', 'desc');
        } else {
            $query->where('departure_time', '>=', now())->orderBy('departure_time', 'asc');
        }

        $flights = $query->get();

        // Ambil data pendukung untuk form tambah/edit
        $airlines = Airline::all();
        $airports = Airport::all();

        // Kirimkan juga variabel $tab agar tampilan blade tahu sedang di tab mana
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
            'repeat_days'          => 'nullable|integer|min:1|max:60', // Validasi fitur Bulk
        ],[
            'arrival_time.after' => 'Waktu Tiba tidak logis! Jam atau tanggal tiba harus lebih akhir daripada Waktu Berangkat (periksa kembali AM/PM atau format jam 24-jam Anda).',
            'price.numeric'      => 'Harga tiket hanya boleh berupa angka tanpa simbol titik atau koma (Contoh benar: 1250000).',
        ]);

        // Ambil angka pengulangan hari (Default: 1 hari)
        $repeatDays = (int) ($validated['repeat_days'] ?? 1);

        // Hapus repeat_days dari array agar tidak menyebabkan error Mass Assignment SQL
        unset($validated['repeat_days']);

        // Solusi 2: Looping untuk membuat tiket massal (Bulk Creator)
        for ($i = 0; $i < $repeatDays; $i++) {
            $flightData = $validated;

            // Tambahkan $i hari ke jadwal keberangkatan dan kepulangan
            $flightData['departure_time'] = \Carbon\Carbon::parse($request->departure_time)->addDays($i);
            $flightData['arrival_time']   = \Carbon\Carbon::parse($request->arrival_time)->addDays($i);

            Flight::create($flightData);
        }

        return back()->with('success', "Berhasil menerbitkan {$repeatDays} jadwal penerbangan!");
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
     * Memproses pembaruan data jadwal & harga ke database
     */
    public function update(Request $request, $id)
    {
        $request->validate([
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
        ]);

        $flight = Flight::findOrFail($id);
        $flight->update($request->all());

        return redirect()->route('admin.flights.index')->with('success', 'Jadwal penerbangan dan harga berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $flight = Flight::findOrFail($id);
        $flight->delete();
        return back()->with('success', 'Jadwal penerbangan berhasil dihapus!');
    }
}
