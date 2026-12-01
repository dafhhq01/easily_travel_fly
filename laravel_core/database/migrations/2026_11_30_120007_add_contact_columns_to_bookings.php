<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom kontak pemesan (contact_name/email/phone) pada tabel
     * bookings yang digunakan alur checkout namun belum tersedia di migration
     * lama (ditelakukan mengedit migration lama).
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'contact_name')) {
                $table->string('contact_name')->nullable()->after('booking_code');
            }
            if (! Schema::hasColumn('bookings', 'contact_email')) {
                $table->string('contact_email')->nullable()->after('contact_name');
            }
            if (! Schema::hasColumn('bookings', 'contact_phone')) {
                $table->string('contact_phone')->nullable()->after('contact_email');
            }
            if (! Schema::hasColumn('bookings', 'total_passengers')) {
                $table->unsignedInteger('total_passengers')->default(1)->after('return_flight_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'contact_name')) {
                $table->dropColumn('contact_name');
            }
            if (Schema::hasColumn('bookings', 'contact_email')) {
                $table->dropColumn('contact_email');
            }
            if (Schema::hasColumn('bookings', 'contact_phone')) {
                $table->dropColumn('contact_phone');
            }
        });
    }
};
