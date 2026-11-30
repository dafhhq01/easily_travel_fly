<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menyimpan snapshot immutable harga, rute, maskapai, dan jadwal pada
     * saat booking dibuat, sehingga tidak berubah oleh mutasi data master
     * (P0-6).
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->json('snapshot')->nullable()->after('total_price');
            $table->timestamp('snapshot_at')->nullable()->after('snapshot');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['snapshot', 'snapshot_at']);
        });
    }
};
