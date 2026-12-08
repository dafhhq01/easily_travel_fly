<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Rilis seat hold yang sudah kedaluwarsa setiap menit (P0-5).
Schedule::command('inventory:release-expired')->everyMinute();

// Anonimisasi dan hapus dokumen identitas penumpang yang kedaluwarsa retensi
// setiap hari pagi (P1-2). Tidak menghapus histori transaksi keuangan.
Schedule::command('documents:purge-expired')->daily();

// Rekonsiliasi transaksi pembayaran pending ke API provider setiap jam
// (P1-10). Tidak dipanggil saat admin membuka halaman dashboard.
Schedule::command('payments:reconcile-pending')->hourly();
