<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan indeks untuk mendukung pencarian endpoint /search-airports
     * (P1-7) serta pencarian rute di admin.
     */
    public function up(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->index('iata_code', 'airports_iata_code_idx');
            $table->index('city_name', 'airports_city_name_idx');
            $table->index('airport_name', 'airports_airport_name_idx');
            $table->index('status', 'airports_status_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('airports', function (Blueprint $table) {
            $table->dropIndex('airports_iata_code_idx');
            $table->dropIndex('airports_city_name_idx');
            $table->dropIndex('airports_airport_name_idx');
            $table->dropIndex('airports_status_idx');
        });
    }
};
