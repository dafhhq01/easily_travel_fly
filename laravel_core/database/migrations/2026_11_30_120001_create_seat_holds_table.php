<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Tabel penahanan kursi (seat hold) dengan batas waktu kedaluwarsa,
     * untuk menjamin ketersediaan kursi secara atomik saat booking dibuat (P0-5).
     */
    public function up(): void
    {
        Schema::create('seat_holds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('flight_id')->constrained('flights')->onDelete('restrict');
            $table->foreignId('booking_id')->nullable()->constrained('bookings')->onDelete('restrict');
            $table->unsignedInteger('seats_held');
            $table->enum('status', ['held', 'confirmed', 'released', 'expired'])->default('held');
            $table->timestamp('expires_at');
            $table->timestamp('released_at')->nullable();
            $table->timestamps();

            $table->index(['flight_id', 'status']);
            $table->index('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seat_holds');
    }
};
