<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\Airline;
use App\Models\Airport;
use Illuminate\Http\Request;

class FlightController extends Controller
{
    public function index()
    {
        // Ambil data flights beserta relasinya
        $flights = Flight::with(['airline', 'departureAirport', 'arrivalAirport'])->latest()->get();

        // Ambil data pendukung untuk form tambah/edit
        $airlines = Airline::all();
        $airports = Airport::all();

        return view('admin.flights.index', compact('flights', 'airlines', 'airports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'airline_id' => 'required|exists:airlines,id',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'flight_number' => 'required|string|max:20',
            'airplane_name' => 'required|string|max:50',
            'available_seats' => 'required|integer|min:0',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'class' => 'required|string',
            'price' => 'required|numeric|min:0',
        ]);

        Flight::create($validated);

        return back()->with('success', 'Jadwal penerbangan dan harga berhasil diterbitkan!');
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
            'airline_id' => 'required|exists:airlines,id',
            'departure_airport_id' => 'required|exists:airports,id',
            'arrival_airport_id' => 'required|exists:airports,id',
            'flight_number' => 'required|string|max:20',
            'airplane_name' => 'required|string|max:50',
            'available_seats' => 'required|integer|min:0',
            'departure_time' => 'required|date',
            'arrival_time' => 'required|date|after:departure_time',
            'class' => 'required|string',
            'price' => 'required|numeric|min:0',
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
