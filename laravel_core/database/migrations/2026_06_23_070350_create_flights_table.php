<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('flights', function (Blueprint $table) {
            $table->id();

            // Relasi Foreign Key
            $table->foreignId('airline_id')->constrained('airlines')->onDelete('cascade');
            $table->foreignId('departure_airport_id')->constrained('airports')->onDelete('cascade');
            $table->foreignId('arrival_airport_id')->constrained('airports')->onDelete('cascade');

            // Detail Penerbangan
            $table->string('flight_number');
            $table->string('airplane_name');
            $table->dateTime('departure_time');
            $table->dateTime('arrival_time');
            $table->string('class'); // Ekonomi, Bisnis, First Class
            $table->unsignedInteger('price');

            // --- TAMBAHAN BARU DI SINI ---
            $table->unsignedInteger('available_seats')->default(60); // Default 60 kursi
            $table->unsignedInteger('luggage_capacity')->default(15); // Default 20 KG
            // ------------------------------

            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('flights');
    }
};
