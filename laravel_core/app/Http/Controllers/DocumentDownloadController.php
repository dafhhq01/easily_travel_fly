<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Unduhan terproteksi untuk dokumen identitas penumpang (KTP/Paspor)
 * dan e-tiket. File disimpan pada disk `private` di luar web root, sehingga
 * tidak dapat diakses langsung melalui URL publik. Setiap request memverifikasi
 * hak akses melalui Policy: role admin atau kepemilikan user_id booking.
 */
class DocumentDownloadController extends Controller
{
    /**
     * Unduh dokumen identitas atau e-tiket.
     *
     * @param  string  $type  'ktp' | 'passport' | 'eticket'
     * @param  int  $id  ID penumpang (ktp/passport) atau ID booking (eticket)
     * @return Response
     */
    public function download(Request $request, string $type, int $id): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Anda harus login untuk mengunduh dokumen ini.');
        }

        $path = match ($type) {
            'ktp', 'passport' => $this->identityDocumentPath($user, $id, $type),
            'eticket' => $this->eTicketPath($user, $id),
            default => abort(403, 'Jenis dokumen tidak valid.'),
        };

        if (blank($path) || !Storage::disk('private')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return Storage::disk('private')->download($path);
    }

    protected function identityDocumentPath($user, int $passengerId, string $type): ?string
    {
        $passenger = Passenger::with('booking.user')->findOrFail($passengerId);

        // Otorisasi melalui Policy (P1-2): admin atau pemilik booking.
        Gate::authorize('download', $passenger);

        return $type === 'ktp' ? $passenger->ktp_path : $passenger->passport_path;
    }

    protected function eTicketPath($user, int $bookingId): ?string
    {
        $booking = Booking::with('user')->findOrFail($bookingId);

        // Otorisasi melalui Policy (P1-2): admin atau pemilik booking.
        Gate::authorize('view', $booking);

        return $booking->ticket_file_path;
    }
}
