<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Menambahkan kolom sumber dan provider event ID pada audit trail
     * order_status_logs (P0-3 & P0-4).
     */
    public function up(): void
    {
        Schema::table('order_status_logs', function (Blueprint $table) {
            $table->string('source')->default('admin')->after('note');
            $table->string('provider_event_id')->nullable()->index()->after('source');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_status_logs', function (Blueprint $table) {
            $table->dropColumn(['source', 'provider_event_id']);
        });
    }
};
