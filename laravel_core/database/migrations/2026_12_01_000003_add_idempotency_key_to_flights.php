<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan dukungan idempotency key (P1-12) dan unique constraint
     * atas kombinasi business key jadwal (rute + nomor penerbangan + waktu +
     * kelas) sehingga duplikasi jadwal dicegah pada lapisan database.
     */
    public function up(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->string('idempotency_key')->nullable()->unique()->after('status');
            $table->unique([
                'departure_airport_id',
                'arrival_airport_id',
                'flight_number',
                'departure_time',
                'class',
            ], 'flights_schedule_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropUnique('flights_schedule_unique');
            $table->dropUnique(['idempotency_key']);
            $table->dropColumn('idempotency_key');
        });
    }
};
