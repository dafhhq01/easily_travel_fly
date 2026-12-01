<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan status lifecycle (active / inactive / archived) pada
     * Airline, Airport, dan Flight, sehingga data nonaktif/arsip tidak dapat
     * dipakai dalam transaksi baru dan dikecualikan dari pencarian pelanggan (P0-7).
     */
    public function up(): void
    {
        foreach (['airlines', 'airports', 'flights'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (! Schema::hasColumn($tableName, 'status')) {
                    $table->enum('status', ['active', 'inactive', 'archived'])->default('active')->after('is_active');
                    $table->index('status');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['airlines', 'airports', 'flights'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                if (Schema::hasColumn($tableName, 'status')) {
                    $table->dropColumn('status');
                }
            });
        }
    }
};
