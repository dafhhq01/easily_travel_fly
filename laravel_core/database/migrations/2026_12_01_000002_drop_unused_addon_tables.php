<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel addon (booking_addons, insurance_options, baggage_options) hanya
     * menyimpan ID/timestamp dan tidak terpakai lagi karena harga add-on
     * sekarang dipusat di config/booking.php (P1-3). Hapus tabel kosong ini
     * agar skema tetap rapi. Operasi ini reversible.
     */
    public function up(): void
    {
        Schema::dropIfExists('booking_addons');
        Schema::dropIfExists('insurance_options');
        Schema::dropIfExists('baggage_options');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('booking_addons', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('insurance_options', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });

        Schema::create('baggage_options', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }
};
