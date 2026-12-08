<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AirportController extends Controller
{
    /**
     * Menampilkan daftar bandara dengan filter status dan jumlah dependensi.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'active');

        $query = Airport::query();
        if ($tab === 'active') {
            $query->where('status', Airport::STATUS_ACTIVE);
        } elseif ($tab === 'inactive') {
            $query->where('status', Airport::STATUS_INACTIVE);
        } elseif ($tab === 'archived') {
            $query->where('status', Airport::STATUS_ARCHIVED);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('airport_name', 'like', '%'.$s.'%')
                ->orWhere('iata_code', 'like', '%'.$s.'%')
                ->orWhere('city_name', 'like', '%'.$s.'%');
        }

        $airports = $query->latest()->paginate(25)->appends(request()->query());

        return view('admin.airports.index', compact('airports', 'tab'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'airport_name' => 'required|string|max:255',
            'iata_code'    => 'required|string|max:5|unique:airports,iata_code',
            'city_name'    => 'required|string|max:255',
            'country'      => 'required|string|max:255',
        ]);

        Airport::create($validated);

        return back()->with('success', 'Bandara baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $airport = Airport::findOrFail($id);
        return view('admin.airports.edit', compact('airport'));
    }

    public function update(Request $request, $id)
    {
        $airport = Airport::findOrFail($id);

        $validated = $request->validate([
            'airport_name' => 'required|string|max:255',
            'iata_code'    => ['required', 'string', 'max:5', Rule::unique('airports')->ignore($airport->id)],
            'city_name'    => 'required|string|max:255',
            'country'      => 'required|string|max:255',
        ]);

        $airport->update($validated);

        return redirect()->route('admin.airports.index', ['tab' => $airport->status])
            ->with('success', 'Bandara berhasil diperbarui!');
    }

    public function nonaktifkan($id)
    {
        $airport = Airport::findOrFail($id);
        $airport->update(['status' => Airport::STATUS_INACTIVE]);
        return back()->with('success', 'Bandara '.$airport->airport_name.' telah dinonaktifkan.');
    }

    public function arsipkan($id)
    {
        $airport = Airport::findOrFail($id);
        $airport->update(['status' => Airport::STATUS_ARCHIVED]);
        return back()->with('success', 'Bandara '.$airport->airport_name.' telah diarsipkan.');
    }

    public function pulihkan($id)
    {
        $airport = Airport::findOrFail($id);
        $airport->update(['status' => Airport::STATUS_ACTIVE]);
        return back()->with('success', 'Bandara '.$airport->airport_name.' telah dipulihkan.');
    }

    public function destroy($id)
    {
        $airport = Airport::findOrFail($id);

        if ($airport->hasDependentFlights()) {
            return back()->withErrors('Bandara tidak dapat dihapus karena masih digunakan oleh penerbangan terkait. Nonaktifkan atau arsipkan bandara ini sebagai gantinya.');
        }

        $airport->delete();
        return back()->with('success', 'Bandara berhasil dihapus!');
    }

    public function dependencyCount($id)
    {
        $airport = Airport::findOrFail($id);
        return response()->json([
            'departure_flights' => $airport->departureFlights()->count(),
            'arrival_flights' => $airport->arrivalFlights()->count(),
        ]);
    }
}
