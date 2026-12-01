<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Catatan event provider yang telah diproses untuk deduplikasi webhook
     * (replay protection) (P0-4).
     */
    public function up(): void
    {
        Schema::create('provider_events', function (Blueprint $table) {
            $table->id();
            $table->string('provider'); // doku | midtrans
            $table->string('event_id')->unique(); // Request-Id (DOKU) atau kunci komposit (Midtrans)
            $table->string('type'); // transaction status / event tipe
            $table->json('payload')->nullable(); // payload minimum yang sudah difilter
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();

            $table->index(['provider', 'event_id']);
            $table->index('processed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('provider_events');
    }
};
