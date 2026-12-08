<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AirlineController extends Controller
{
    /**
     * Menampilkan daftar maskapai dengan filter status dan jumlah dependensi.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'active');

        $query = Airline::query();
        if ($tab === 'active') {
            $query->where('status', Airline::STATUS_ACTIVE);
        } elseif ($tab === 'inactive') {
            $query->where('status', Airline::STATUS_INACTIVE);
        } elseif ($tab === 'archived') {
            $query->where('status', Airline::STATUS_ARCHIVED);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', '%'.$s.'%')
                ->orWhere('iata_code', 'like', '%'.$s.'%');
        }

        $airlines = $query->latest()->paginate(25)->appends(request()->query());

        return view('admin.airlines.index', compact('airlines', 'tab'));
    }

    /**
     * Menyimpan maskapai baru beserta logo-nya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'iata_code' => 'required|string|max:5|unique:airlines,iata_code',
            'logo'      => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo_path'] = $path;
        }

        Airline::create($validated);

        return back()->with('success', 'Maskapai baru berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit maskapai dengan validasi uniqueness (P1-11).
     */
    public function edit($id)
    {
        $airline = Airline::findOrFail($id);
        return view('admin.airlines.edit', compact('airline'));
    }

    /**
     * Memperbarui maskapai (P1-11).
     */
    public function update(Request $request, $id)
    {
        $airline = Airline::findOrFail($id);

        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'iata_code' => ['required', 'string', 'max:5', Rule::unique('airlines')->ignore($airline->id)],
            'logo'      => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($airline->logo_path) {
                Storage::disk('public')->delete($airline->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $airline->update($request->only(['name', 'iata_code']));

        if (isset($validated['logo_path'])) {
            $airline->update(['logo_path' => $validated['logo_path']]);
        }

        return redirect()->route('admin.airlines.index', ['tab' => $airline->status])
            ->with('success', 'Maskapai berhasil diperbarui!');
    }

    /**
     * Menonaktifkan maskapai (tidak dapat dipesan, tetap tersimpan).
     */
    public function nonaktifkan($id)
    {
        $airline = Airline::findOrFail($id);
        $airline->update(['status' => Airline::STATUS_INACTIVE]);

        return back()->with('success', 'Maskapai '.$airline->name.' telah dinonaktifkan.');
    }

    /**
     * Mengarsipkan maskapai (referensi histori tetap utuh, tidak dapat dihapus).
     */
    public function arsipkan($id)
    {
        $airline = Airline::findOrFail($id);
        $airline->update(['status' => Airline::STATUS_ARCHIVED]);

        return back()->with('success', 'Maskapai '.$airline->name.' telah diarsipkan.');
    }

    /**
     * Memulihkan maskapai ke status aktif (setelah validasi ulang).
     */
    public function pulihkan($id)
    {
        $airline = Airline::findOrFail($id);
        $airline->update(['status' => Airline::STATUS_ACTIVE]);

        return back()->with('success', 'Maskapai '.$airline->name.' telah dipulihkan.');
    }

    /**
     * Menghapus maskapai. Dibatalkan jika masih memiliki penerbangan terkait,
     * agar histori transaksi tidak hilang secara cascade (P0-7).
     * Tombol hapus permanen disembunyikan di UI untuk data yang memiliki relasi.
     */
    public function destroy($id)
    {
        $airline = Airline::findOrFail($id);

        if ($airline->hasDependentFlights()) {
            return back()->withErrors('Maskapai tidak dapat dihapus karena masih memiliki penerbangan terkait. Nonaktifkan atau arsipkan maskapai ini sebagai gantinya.');
        }

        if ($airline->logo_path) {
            Storage::disk('public')->delete($airline->logo_path);
        }

        $airline->delete();

        return back()->with('success', 'Maskapai berhasil dihapus!');
    }

    /**
     * Jumlah penerbangan yang merujuk ke maskapai ini (dependency count).
     */
    public function dependencyCount($id)
    {
        $airline = Airline::findOrFail($id);
        return response()->json(['flights' => $airline->flights()->count()]);
    }
}
