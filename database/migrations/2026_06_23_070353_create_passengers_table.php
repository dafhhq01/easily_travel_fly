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
        Schema::create('passengers', function (Blueprint $table) {
            $table->id();
            // Setiap penumpang wajib terikat ke 1 ID booking
            $table->foreignId('booking_id')->constrained('bookings')->onDelete('cascade');

            $table->enum('type', ['adult', 'child', 'infant'])->default('adult');

            $table->string('full_name');

            // PERBAIKAN: Pisah nomor identitas menjadi dua kolom mandiri
            $table->string('ktp_number')->nullable();      // Nomor KTP
            $table->string('passport_number')->nullable(); // Nomor Passport

            // TEMPAT MENYIMPAN FILE (Dua-duanya bisa terisi sekaligus)
            $table->string('ktp_path')->nullable();        // File Foto KTP
            $table->string('passport_path')->nullable();   // File Foto Passport

            // Kolom baru ditaruh di sini (pengganti ->after('passport_path'))
            $table->string('seat_number')->nullable(); // Contoh: 14A
            

            $table->date('dob'); // Date of Birth (Tanggal Lahir)
            $table->string('nationality')->default('Indonesia');
            $table->string('phone_emergency')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passengers');
    }
};
