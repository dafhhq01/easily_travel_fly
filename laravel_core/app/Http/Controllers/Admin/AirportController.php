<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;

class AirportController extends Controller
{
    public function index()
    {
        $airports = Airport::latest()->get();
        return view('admin.airports.index', compact('airports'));
    }

    public function store(Request $request)
    {
        // 1. Tampung hasil validasi ke dalam variabel $validated
        $validated = $request->validate([
            'airport_name' => 'required|string|max:255',
            'iata_code'    => 'required|string|max:5|unique:airports,iata_code',
            'city_name'    => 'required|string|max:255',
            'country'      => 'required|string|max:255',
        ]);

        // 2. Masukkan HANYA data yang sudah divalidasi ke database (bebas dari _token)
        Airport::create($validated);

        return back()->with('success', 'Bandara baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $airport = Airport::findOrFail($id);

        // Tolak penghapusan fisik jika bandara masih digunakan oleh penerbangan
        // agar histori transaksi tidak hilang secara cascade (P0-7).
        if ($airport->hasDependentFlights()) {
            return back()->withErrors('Bandara tidak dapat dihapus karena masih digunakan oleh penerbangan terkait. Nonaktifkan atau arsipkan bandara ini sebagai gantinya.');
        }

        $airport->delete();
        return back()->with('success', 'Bandara berhasil dihapus!');
    }
}
