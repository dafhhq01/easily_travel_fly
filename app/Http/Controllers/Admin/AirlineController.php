<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;

class AirlineController extends Controller
{
    public function index()
    {
        $airlines = Airline::latest()->get();
        return view('admin.airlines.index', compact('airlines'));
    }

    public function store(Request $request)
    {
        // 1. Jalankan validasi dan langsung tampung hasilnya ke variabel $validated
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'iata_code' => 'required|string|max:5|unique:airlines,iata_code',
        ]);

        // 2. Kirim array $validated (bukan $request->all()) ke database
        Airline::create($validated);

        // 3. Kembalikan respons sukses ke halaman sebelumnya
        return back()->with('success', 'Maskapai baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $airline = Airline::findOrFail($id);
        $airline->delete();
        return back()->with('success', 'Maskapai berhasil dihapus!');
    }
}
