<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom `token` (snap token Midtrans / payment URL DOKU) pada
     * tabel payment_attempts agar referensi transaksi provider tidak lagi
     * menumpuk di kolom midtrans_snap_token / midtrans_order_id pada bookings
     * (P1-5). Kolom lama di bookings dipertahankan sebagai fallback baca untuk
     * data lama.
     */
    public function up(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->text('token')->nullable()->after('provider_reference');
            $table->index('token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->dropIndex(['token']);
            $table->dropColumn('token');
        });
    }
};
