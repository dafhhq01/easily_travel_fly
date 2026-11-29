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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (pembeli)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('booking_code')->unique(); // Contoh: EAS-20260625-XXXX
            $table->enum('trip_type', ['one_way', 'round_trip', 'multi_city'])->default('one_way');

            // Menghubungkan ke penerbangan pergi
            $table->foreignId('flight_id')->constrained('flights')->onDelete('cascade');

            // Menghubungkan ke penerbangan pulang (nullable jika hanya one_way)
            $table->foreignId('return_flight_id')->nullable()->constrained('flights')->onDelete('set null');

            $table->integer('insurance_price')->default(0);
            $table->integer('baggage_price')->default(0);

            $table->integer('total_price');

            // Kolom Status (Sesuai Flow Blueprint)
            $table->string('payment_status')->default('Pending Payment');
            $table->string('order_status')->default('Pending Payment'); // Pending Payment, Paid, Processing, Ticket Uploaded, Completed, Cancelled

            // Integrasi Midtrans Core
            $table->string('midtrans_snap_token')->nullable();
            $table->string('midtrans_order_id')->nullable();

            // Output dari Admin
            $table->string('ticket_file_path')->nullable(); // Lokasi PDF E-Tiket
            $table->text('admin_notes')->nullable(); // Catatan rahasia internal admin

            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
