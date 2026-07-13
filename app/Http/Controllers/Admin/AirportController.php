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
        $airport->delete();
        return back()->with('success', 'Bandara berhasil dihapus!');
    }
}
