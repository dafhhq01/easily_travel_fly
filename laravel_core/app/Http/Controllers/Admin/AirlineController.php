<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AirlineController extends Controller
{
    /**
     * Menampilkan daftar maskapai.
     */
    public function index()
    {
        $airlines = Airline::latest()->get();
        return view('admin.airlines.index', compact('airlines'));
    }

    /**
     * Menyimpan maskapai baru beserta logo-nya.
     */
    public function store(Request $request)
    {
        // Validasi input data maskapai
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'iata_code' => 'required|string|max:5|unique:airlines,iata_code',
            'logo'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Proses handle file upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo_path'] = $path;
        }

        // Simpan record ke database
        Airline::create($validated);

        return back()->with('success', 'Maskapai baru berhasil ditambahkan!');
    }

    /**
     * Menghapus maskapai. Dibatalkan jika masih memiliki penerbangan terkait,
     * agar histori transaksi tidak hilang secara cascade (P0-7).
     */
    public function destroy($id)
    {
        $airline = Airline::findOrFail($id);

        if ($airline->hasDependentFlights()) {
            return back()->withErrors('Maskapai tidak dapat dihapus karena masih memiliki penerbangan terkait. Nonaktifkan atau arsipkan maskapai ini sebagai gantinya.');
        }

        // Hapus file fisik dari storage jika ada
        if ($airline->logo_path) {
            Storage::disk('public')->delete($airline->logo_path);
        }

        $airline->delete();

        return back()->with('success', 'Maskapai berhasil dihapus!');
    }
}