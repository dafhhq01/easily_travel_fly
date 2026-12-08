<?php

// --- IMPORT CONTROLLER ---
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

// Frontend Controllers
use App\Http\Controllers\FlightController; // Tetap untuk frontend
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DokuWebhookController;
use App\Http\Controllers\DocumentDownloadController;
use App\Http\Controllers\MidtransWebhookController;

// Admin Controllers (Gunakan 'as' untuk membedakan Flight Controller Admin)
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AirlineController;
use App\Http\Controllers\Admin\AirportController;
use App\Http\Controllers\Admin\FlightController as AdminFlightController; // <-- KUNCI FIX-NYA DI SINI!

use App\Models\Airport;
use Illuminate\Http\Request;

// --- ROUTE FRONTEND (PEMBELI) ---
// Halaman Utama / Landing Page (Menggantikan closure welcome bawaan)
Route::get('/', [FlightController::class, 'index'])->name('home');

// Halaman Hasil Pencarian Tiket
Route::get('/search', [FlightController::class, 'search'])->name('flights.search');

Route::get('/airlines/{id}/flights', [FlightController::class, 'airlineFlightsPage'])
    ->name('airlines.flights');
Route::get('/airlines/{id}/flights/preview', [FlightController::class, 'airlineFlights'])
    ->name('airlines.flights.preview');

// Halaman Detail Penerbangan & Pilihan Add-on
Route::get('/flight/{id}', [FlightController::class, 'show'])->name('flights.show');

Route::get('/refund-policy', function () {
    return view('frontend.refund-policy');
})->name('refund.policy');

// --- INTEGRASI ROUTE DASHBOARD (BUYER vs ADMIN) ---
Route::get('/dashboard', function () {
    // Jika yang login adalah admin, lempar ke dashboard admin
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // 2. IMPLEMENTASI DI SINI: Jika dia pembeli (buyer), ambil riwayat booking-nya
    $bookings = Booking::with(['flight.airline', 'flight.departureAirport', 'flight.arrivalAirport'])
        ->where('user_id', Auth::id()) // Menggunakan Facade Auth::id() agar clean
        ->latest()
        ->get();

    // Lempar data bookings ke view dashboard milik pembeli
    return view('dashboard', compact('bookings'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route yang hanya bisa diakses oleh user yang sudah login DAN rolenya admin
// --- ROUTE ADMIN DASHBOARD ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Tampilan list pesanan & statistik
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Tampilan detail manifest data penumpang
    Route::get('/order/{id}', [DashboardController::class, 'show'])->name('order.show');
    
    // Proses update status pesanan
    Route::post('/order/{id}/update', [DashboardController::class, 'updateStatus'])->name('order.update');
    
    Route::post('/order/{id}/upload-ticket', [DashboardController::class, 'uploadTicket'])->name('order.upload-ticket');
    // Tempat kodingan CRUD Master Data kamu nanti...

    // ROUTE BARU FASE 6: CRUD AIRLINES (+ lifecycle P1-11)
    Route::get('/airlines', [AirlineController::class, 'index'])->name('airlines.index');
    Route::post('/airlines/store', [AirlineController::class, 'store'])->name('airlines.store');
    Route::get('/airlines/{id}/edit', [AirlineController::class, 'edit'])->name('airlines.edit');
    Route::put('/airlines/{id}', [AirlineController::class, 'update'])->name('airlines.update');
    Route::post('/airlines/{id}/nonaktifkan', [AirlineController::class, 'nonaktifkan'])->name('airlines.nonaktifkan');
    Route::post('/airlines/{id}/arsipkan', [AirlineController::class, 'arsipkan'])->name('airlines.arsipkan');
    Route::post('/airlines/{id}/pulihkan', [AirlineController::class, 'pulihkan'])->name('airlines.pulihkan');
    Route::get('/airlines/{id}/dependency-count', [AirlineController::class, 'dependencyCount'])->name('airlines.dependency-count');
    Route::delete('/airlines/{id}', [AirlineController::class, 'destroy'])->name('airlines.destroy');

    // ROUTE BARU FASE 6: CRUD AIRPORTS (+ lifecycle P1-11)
    Route::get('/airports', [AirportController::class, 'index'])->name('airports.index');
    Route::post('/airports/store', [AirportController::class, 'store'])->name('airports.store');
    Route::get('/airports/{id}/edit', [AirportController::class, 'edit'])->name('airports.edit');
    Route::put('/airports/{id}', [AirportController::class, 'update'])->name('airports.update');
    Route::post('/airports/{id}/nonaktifkan', [AirportController::class, 'nonaktifkan'])->name('airports.nonaktifkan');
    Route::post('/airports/{id}/arsipkan', [AirportController::class, 'arsipkan'])->name('airports.arsipkan');
    Route::post('/airports/{id}/pulihkan', [AirportController::class, 'pulihkan'])->name('airports.pulihkan');
    Route::get('/airports/{id}/dependency-count', [AirportController::class, 'dependencyCount'])->name('airports.dependency-count');
    Route::delete('/airports/{id}', [AirportController::class, 'destroy'])->name('airports.destroy');

    // ROUTE FASE 6: CRUD FLIGHTS (AdminFlightController) + lifecycle P1-11
    Route::get('/flights', [AdminFlightController::class, 'index'])->name('flights.index');
    Route::post('/flights/store', [AdminFlightController::class, 'store'])->name('flights.store');
    Route::get('/flights/{id}/edit', [AdminFlightController::class, 'edit'])->name('flights.edit');
    Route::put('/flights/{id}', [AdminFlightController::class, 'update'])->name('flights.update');
    Route::post('/flights/{id}/nonaktifkan', [AdminFlightController::class, 'nonaktifkan'])->name('flights.nonaktifkan');
    Route::post('/flights/{id}/arsipkan', [AdminFlightController::class, 'arsipkan'])->name('flights.arsipkan');
    Route::post('/flights/{id}/pulihkan', [AdminFlightController::class, 'pulihkan'])->name('flights.pulihkan');
    Route::get('/flights/{id}/dependency-count', [AdminFlightController::class, 'dependencyCount'])->name('flights.dependency-count');
    Route::delete('/flights/{id}', [AdminFlightController::class, 'destroy'])->name('flights.destroy');
});


Route::get('/search-airports', function (Request $request) {
    // Validasi eksplisit: q wajib string, maksimal 50 karakter (P1-7).
    $validated = $request->validate([
        'q' => ['required', 'string', 'max:50'],
    ]);

    $q = $validated['q'];

    $airports = Airport::where('city_name', 'like', "%{$q}%")
        ->orWhere('airport_name', 'like', "%{$q}%")
        ->orWhere('iata_code', 'like', "%{$q}%")
        ->limit(10)
        ->get()
        ->map(fn ($airport) => [
            // Hanya field minimum yang dibutuhkan autocomplete (P1-7).
            'id' => $airport->id,
            'code' => $airport->iata_code,
            'name' => $airport->airport_name,
            'city' => $airport->city_name,
            'country' => $airport->country,
        ]);

    return response()->json($airports);
})->middleware('throttle:60,1')->name('search-airports');

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [BookingController::class, 'checkoutForm'])->name('checkout.form');
    
    // ROUTE BARU FASE 3:
    Route::post('/checkout/store', [BookingController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/review/{id}', [BookingController::class, 'reviewOrder'])->name('checkout.review');

    // Route penjemput token Midtrans Snap
    Route::get('/checkout/payment/token/{id}', [BookingController::class, 'getSnapToken'])->name('checkout.payment.token');

    Route::get('/dashboard/order/{id}', [BookingController::class, 'showDetails'])->name('booking.show');

    // Unduhan dokumen terproteksi (KTP, Paspor, E-Tiket) — otorisasi dicek per request
    Route::get('/documents/{type}/{id}', [DocumentDownloadController::class, 'download'])
        ->name('documents.download');
});

// Jalur Webhook Publik untuk Midtrans Notification
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handleNotification']);

// Jalur Webhook Publik untuk DOKU Checkout Notification
Route::post('/doku/webhook', [DokuWebhookController::class, 'handleNotification']);

require __DIR__ . '/auth.php';