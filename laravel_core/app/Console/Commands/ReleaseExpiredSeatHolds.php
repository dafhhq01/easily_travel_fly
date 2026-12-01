<?php

namespace App\Console\Commands;

use App\Models\SeatHold;
use Illuminate\Console\Command;

/**
 * Melepaskan SeatHold yang sudah melewati batas waktu kedaluwarsa (expires_at)
 * secara atomik dan idempoten, serta mengembalikan available_seats ke masing-masing
 * Flight. Cocok dijalankan melalui scheduler setiap menit.
 */
class ReleaseExpiredSeatHolds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:release-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Release expired seat holds and return available seats to flights';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $expiredHolds = SeatHold::expired()->get();

        $count = 0;
        foreach ($expiredHolds as $hold) {
            $hold->expire();
            $count++;
        }

        $this->info("Released {$count} expired seat hold(s).");

        return self::SUCCESS;
    }
}
