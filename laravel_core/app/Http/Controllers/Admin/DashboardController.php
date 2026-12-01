<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\OrderStatusLog;
use App\Services\DokuService;
use App\Services\OrderStatusTransitionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    /**
     * Menampilkan semua daftar pesanan masuk di Dashboard Admin
     */
    public function index()
    {
        $bookings = Booking::with(['user', 'flight.airline', 'flight.departureAirport', 'flight.arrivalAirport'])
            ->latest()
            ->paginate(25)
            ->appends(request()->query());

        // Hitung omset berdasarkan status pembayaran, bukan status pemenuhan tiket.
        $totalRevenue = $bookings->where('payment_status', 'paid')->sum('total_price');

        $stats = [
            'total_orders'    => $bookings->total(),
            'total_revenue'   => $totalRevenue,
            'pending_orders'  => $bookings->where('payment_status', 'pending')->count(),
            'paid_orders'     => $bookings->where('payment_status', 'paid')->count(),
        ];

        return view('admin.dashboard', compact('bookings', 'stats'));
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
     * Memperbarui status pemenuhan tiket secara manual oleh admin.
     * Status pembayaran (payment_status) tidak boleh diubah melalui form ini;
     * hanya bisa berubah melalui webhook provider yang terverifikasi atau
     * aksi pembayaran manual terotorisasi terpisah.
     */
    public function updateStatus(Request $request, $id, OrderStatusTransitionService $transitionService)
    {
        $request->validate([
            'order_status' => ['required', 'string', Rule::in([
                OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
                OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
                OrderStatusTransitionService::FULFILLMENT_COMPLETED,
                OrderStatusTransitionService::FULFILLMENT_CANCELLED,
            ])],
            'admin_notes'  => 'nullable|string',
        ]);

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->order_status;

        $booking = $transitionService->transitionFulfillment(
            $booking,
            $request->order_status,
            (string) auth()->id(),
            $request->admin_notes ?? "Status fulfillment diubah oleh admin dari {$oldStatus}.",
            'admin'
        );

        return back()->with('success', 'Status pemenuhan tiket berhasil diperbarui!');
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
        $oldStatus = $booking->order_status;

        if ($request->file('ticket_file')) {
            if ($booking->ticket_file_path) {
                Storage::disk('private')->delete($booking->ticket_file_path);
            }

            $filePath = $request->file('ticket_file')->store('etickets', 'private');

            // Upload e-tiket adalah tindakan PEMENUHAN, bukan bukti uang diterima.
            // Hanya ubah order_status (fulfillment), JANGAN payment_status.
            app(OrderStatusTransitionService::class)->transitionFulfillment(
                $booking,
                OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
                (string) auth()->id(),
                'E-Tiket PDF di-upload oleh admin.',
                'admin'
            );

            $booking->update(['ticket_file_path' => $filePath]);

            OrderStatusLog::create([
                'booking_id'  => $booking->id,
                'from_status' => $oldStatus,
                'to_status'   => OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
                'changed_by'  => auth()->id(),
                'note'        => 'E-Tiket PDF berhasil di-upload oleh admin (fulfillment hanya, payment status tidak berubah).',
                'source'      => 'admin',
            ]);

            return back()->with('success', 'E-Tiket PDF berhasil di-upload. Status pembayaran tidak diubah oleh upload tiket.');
        }

        return back()->withErrors(['ticket_file' => 'Terjadi kesalahan sistem saat memproses file. Silakan coba lagi.']);
    }
}
