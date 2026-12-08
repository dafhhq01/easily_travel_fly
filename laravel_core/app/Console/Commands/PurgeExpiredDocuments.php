<?php

namespace App\Console\Commands;

use App\Models\Passenger;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Melakukan purge / anonimisasi dokumen identitas penumpang (KTP/Paspor)
 * yang telah melewati batas waktu retensi.
 *
 * Hanya meredaksi data identitas dan menghapus berkas file; histori
 * transaksi keuangan (booking, payment attempt, order status log) tetap
 * utuh dan tidak dihapus (P1-2).
 */
class PurgeExpiredDocuments extends Command
{
    protected $signature = 'documents:purge-expired
                            {--days= : Override batas retensi dalam hari (default dari config booking.document_retention_days)}';

    protected $description = 'Anonimisasi dan hapus dokumen identitas penumpang yang kedaluwarsa retensi';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?? config('booking.document_retention_days', 90));
        $cutoff = now()->subDays($days);

        $passengers = Passenger::where('created_at', '<', $cutoff)
            ->where(function ($q) {
                $q->whereNotNull('ktp_number')
                    ->orWhereNotNull('passport_number')
                    ->orWhereNotNull('ktp_path')
                    ->orWhereNotNull('passport_path');
            })
            ->get();

        $count = 0;
        foreach ($passengers as $passenger) {
            $bookingCode = optional($passenger->booking)->booking_code ?? $passenger->id;

            // Hapus berkas file dari storage private (jika ada).
            foreach ([$passenger->ktp_path, $passenger->passport_path] as $path) {
                if ($path && Storage::disk('private')->exists($path)) {
                    Storage::disk('private')->delete($path);
                }
            }

            // Redaksi nomor identitas; histori booking/finansial tetap utuh.
            $passenger->update([
                'ktp_number' => null,
                'passport_number' => null,
                'ktp_path' => null,
                'passport_path' => null,
            ]);

            $count++;
            Log::info('Dokumen identitas penumpang dipurge', [
                'passenger_id' => $passenger->id,
                'booking_code' => $bookingCode,
                'redacted' => true,
            ]);
        }

        $this->info("{$count} dokumen identitas penumpang dipurge (retensi {$days} hari).");

        return self::SUCCESS;
    }
}
