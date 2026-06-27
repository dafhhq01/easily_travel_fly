<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\FlightController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MidtransWebhookController;

// --- ROUTE FRONTEND (PEMBELI) ---
// Halaman Utama / Landing Page (Menggantikan closure welcome bawaan)
Route::get('/', [FlightController::class, 'index'])->name('home');

// Halaman Hasil Pencarian Tiket
Route::get('/search', [FlightController::class, 'search'])->name('flights.search');

// Halaman Detail Penerbangan & Pilihan Add-on
Route::get('/flight/{id}', [FlightController::class, 'show'])->name('flights.show');

Route::get('/dashboard', function () {
    // Menggunakan Facade Auth::user()
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route yang hanya bisa diakses oleh user yang sudah login DAN rolenya admin
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Tempat kodingan CRUD Master Data & Katalog kamu nanti...

});

Route::middleware('auth')->group(function () {
    Route::get('/checkout', [BookingController::class, 'checkoutForm'])->name('checkout.form');
    
    // ROUTE BARU FASE 3:
    Route::post('/checkout/store', [BookingController::class, 'store'])->name('checkout.store');
    Route::get('/checkout/review/{id}', [BookingController::class, 'reviewOrder'])->name('checkout.review');

    // Route penjemput token Midtrans Snap
    Route::get('/checkout/payment/token/{id}', [BookingController::class, 'getSnapToken'])->name('checkout.payment.token');
});

// Jalur Webhook Publik untuk Midtrans Notification
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handleNotification']);

require __DIR__ . '/auth.php';
