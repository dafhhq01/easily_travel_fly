<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Rilis seat hold yang sudah kedaluwarsa setiap menit (P0-5).
Schedule::command('inventory:release-expired')->everyMinute();
