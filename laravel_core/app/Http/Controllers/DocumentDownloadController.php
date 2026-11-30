<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Passenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Unduhan terproteksi untuk dokumen identitas penumpang (KTP/Paspor)
 * dan e-tiket. File disimpan pada disk `private` di luar web root, sehingga
 * tidak dapat diakses langsung melalui URL publik. Setiap request memverifikasi
 * hak akses: role admin atau kepemilikan user_id booking.
 */
class DocumentDownloadController extends Controller
{
    /**
     * Unduh dokumen identitas atau e-tiket.
     *
     * @param  string  $type  'ktp' | 'passport' | 'eticket'
     * @param  int  $id  ID penumpang (ktp/passport) atau ID booking (eticket)
     * @return BinaryFileResponse
     */
    public function download(Request $request, string $type, int $id): BinaryFileResponse
    {
        $user = $request->user();

        if (!$user) {
            abort(403, 'Anda harus login untuk mengunduh dokumen ini.');
        }

        $isAdmin = $user->role === 'admin';

        $path = match ($type) {
            'ktp', 'passport' => $this->identityDocumentPath($user, $isAdmin, $id, $type),
            'eticket' => $this->eTicketPath($user, $isAdmin, $id),
            default => abort(403, 'Jenis dokumen tidak valid.'),
        };

        if (blank($path) || !Storage::disk('private')->exists($path)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return Storage::disk('private')->download($path);
    }

    protected function identityDocumentPath($user, bool $isAdmin, int $passengerId, string $type): ?string
    {
        $passenger = Passenger::with('booking.user')->findOrFail($passengerId);

        if (!$isAdmin && $passenger->booking->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses dokumen identitas penumpang ini.');
        }

        return $type === 'ktp' ? $passenger->ktp_path : $passenger->passport_path;
    }

    protected function eTicketPath($user, bool $isAdmin, int $bookingId): ?string
    {
        $booking = Booking::findOrFail($bookingId);

        if (!$isAdmin && $booking->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses e-tiket pesanan ini.');
        }

        return $booking->ticket_file_path;
    }
}
