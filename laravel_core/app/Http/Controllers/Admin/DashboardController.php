<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\OrderStatusLog;
use App\Services\DokuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DashboardController extends Controller
{
    /**
     * Menampilkan semua daftar pesanan masuk di Dashboard Admin
     */
    public function index()
    {
        $bookings = Booking::with(['user', 'flight.airline', 'flight.departureAirport', 'flight.arrivalAirport'])
            ->latest()
            ->get();

        // Fallback sinkronisasi DOKU untuk maksimal 5 transaksi Pending Payment terbaru agar dashboard tetap cepat
        if (config('services.payment_gateway') === 'doku') {
            $dokuService = app(DokuService::class);
            $bookings->filter(fn (Booking $b) => $b->order_status === 'Pending Payment' && filter_var($b->midtrans_snap_token, FILTER_VALIDATE_URL))
                ->take(5)
                ->each(fn (Booking $b) => $dokuService->syncIfPending($b));
        }

        // PERBAIKAN: Hitung omset berdasarkan status pembayaran, bukan status order
        $totalRevenue = $bookings->where('payment_status', 'Success')->sum('total_price');

        // Logika Sapaan
        $hour = date('H');
        if ($hour >= 5 && $hour < 11) {
            $greeting = "Good Morning";
            $icon = "sun";
            $color = "text-amber-500";
        } elseif ($hour >= 11 && $hour < 15) {
            $greeting = "Good Afternoon";
            $icon = "sun-medium";
            $color = "text-orange-500";
        } elseif ($hour >= 15 && $hour < 19) {
            $greeting = "Good Evening";
            $icon = "sunset";
            $color = "text-rose-500";
        } else {
            $greeting = "Good Night";
            $icon = "moon";
            $color = "text-indigo-500";
        }

        $stats = [
            'total_orders'    => $bookings->count(),
            'total_revenue'   => $totalRevenue,
            'pending_orders'  => $bookings->where('order_status', 'Pending Payment')->count(),
            // Gunakan whereIn agar Paid, Processing, dan Ticket Uploaded masuk hitungan
            'paid_orders'     => $bookings->whereIn('order_status', ['Paid', 'Processing', 'Ticket Uploaded', 'Completed'])->count(),
        ];

        return view('admin.dashboard', compact('bookings', 'stats', 'greeting', 'icon', 'color'));
    }

    /**
     * Menampilkan detail manifest penumpang untuk di-copy paste admin
     */
    public function show($id)
    {
        $booking = Booking::with([
            'user',
            'flight.airline',
            'flight.departureAirport',
            'flight.arrivalAirport',
            // Tambahkan relasi returnFlight di bawah ini agar data kepulangan ikut terbawa
            'returnFlight.airline',
            'returnFlight.departureAirport',
            'returnFlight.arrivalAirport',
            'passengers'
        ])->findOrFail($id);

        app(DokuService::class)->syncIfPending($booking);

        return view('admin.order-detail', compact('booking'));
    }

    /**
     * Memperbarui status pesanan secara manual oleh admin
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'order_status' => 'required|string',
            'admin_notes'  => 'nullable|string'
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->order_status;

        DB::beginTransaction();
        try {
            // --- SINKRONISASI STATUS UNTUK PEMBAYARAN MANUAL VIA WA ---
            $paymentStatus = $booking->payment_status;
            $paidAt = $booking->paid_at;

            if (in_array($request->order_status, ['Paid', 'Completed', 'Ticket Uploaded'])) {
                $paymentStatus = 'Success';
                $paidAt = $paidAt ?? now(); // Isi waktu bayar jika belum ada
            } elseif ($request->order_status === 'Cancelled') {
                $paymentStatus = 'Failed/Expired';
            }
            // ------------------------------------------------------------

            // Update kedua kolom status di database secara bersamaan
            $booking->update([
                'payment_status' => $paymentStatus,
                'order_status'   => $request->order_status,
                'admin_notes'    => $request->admin_notes,
                'paid_at'        => $paidAt,
            ]);

            // Catat perubahan ke tabel order_status_logs (Audit Trail)
            OrderStatusLog::create([
                'booking_id'  => $booking->id,
                'from_status' => $oldStatus,
                'to_status'   => $request->order_status,
                'changed_by'  => auth()->id(),
                'note'        => $request->admin_notes ?? 'Status manual update by Admin via WhatsApp workflow',
            ]);

            DB::commit();
            return back()->with('success', 'Perubahan status dan catatan berhasil disimpan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors('Gagal memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Memproses upload file PDF E-Tiket dari Maskapai
     */
    public function uploadTicket(Request $request, $id)
    {
        // 1. Validasi dengan batas 5MB (5120 KB) & pesan error custom berbahasa Indonesia
        $request->validate([
            'ticket_file' => [
                'required',
                'file',
                'mimes:pdf',
                'max:5120', // Maksimal 5 MB
            ],
        ], [
            'ticket_file.required' => 'Wajib memilih file e-tiket PDF sebelum menekan tombol upload.',
            'ticket_file.mimes'    => 'Format file ditolak! Dokumen e-tiket wajib berformat PDF.',
            'ticket_file.max'      => 'Ukuran file e-tiket terlalu besar! Maksimal ukuran file adalah 5 MB.',
            'ticket_file.file'     => 'File yang diupload tidak valid atau rusak.',
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->order_status; // Amankan status sebelum di-update

        if ($request->file('ticket_file')) {
            if ($booking->ticket_file_path) {
                Storage::disk('public')->delete($booking->ticket_file_path);
            }

            $filePath = $request->file('ticket_file')->store('etickets', 'private');

            // SINKRON: Paksa kedua kolom status lunas & terupload naik bersamaan
            $booking->update([
                'ticket_file_path' => $filePath,
                'payment_status'   => 'Success',
                'order_status'     => 'Ticket Uploaded'
            ]);

            // Catat riwayatnya ke tabel log
            OrderStatusLog::create([
                'booking_id'  => $booking->id,
                'from_status' => $oldStatus,
                'to_status'   => 'Ticket Uploaded',
                'changed_by'  => auth()->id(),
                'note'        => 'E-Ticket PDF has been successfully uploaded by Admin.',
            ]);

            return back()->with('success', 'E-Tiket PDF berhasil di-upload dan status otomatis diperbarui!');
        }

        return back()->withErrors(['ticket_file' => 'Terjadi kesalahan sistem saat memproses file. Silakan coba lagi.']);
    }
}
