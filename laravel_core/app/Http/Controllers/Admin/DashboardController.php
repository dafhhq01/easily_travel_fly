<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UploadTicketRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Booking;
use App\Models\OrderStatusLog;
use App\Services\OrderStatusTransitionService;
use App\Support\SafeError;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    // Kolom yang diizinkan untuk pengurutan (mencegah order by injectasi).
    public const SORT_ALLOWLIST = [
        'booking_code',
        'total_price',
        'payment_status',
        'order_status',
        'created_at',
        'updated_at',
    ];

    // Nilai status yang diizinkan untuk filter.
    public const PAYMENT_STATUS_ALLOWLIST = [
        OrderStatusTransitionService::PAYMENT_PENDING,
        OrderStatusTransitionService::PAYMENT_PAID,
        OrderStatusTransitionService::PAYMENT_FAILED,
        OrderStatusTransitionService::PAYMENT_REFUNDED,
    ];

    public const ORDER_STATUS_ALLOWLIST = [
        OrderStatusTransitionService::FULFILLMENT_AWAITING_TICKET,
        OrderStatusTransitionService::FULFILLMENT_TICKET_UPLOADED,
        OrderStatusTransitionService::FULFILLMENT_COMPLETED,
        OrderStatusTransitionService::FULFILLMENT_CANCELLED,
    ];

    public const GATEWAY_ALLOWLIST = ['midtrans', 'doku'];

    /**
     * Menampilkan daftar pesanan dengan pencarian, filter, dan pagination
     * di sisi server (P1-10). Tidak memanggil API provider saat halaman dimuat.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'search'     => 'nullable|string|max:100',
            'payment_status' => ['nullable', Rule::in(self::PAYMENT_STATUS_ALLOWLIST)],
            'order_status'   => ['nullable', Rule::in(self::ORDER_STATUS_ALLOWLIST)],
            'gateway'    => ['nullable', Rule::in(self::GATEWAY_ALLOWLIST)],
            'route'      => 'nullable|string|max:100',
            'date_from'  => 'nullable|date',
            'date_to'    => 'nullable|date|after_or_equal:date_from',
            'sort'       => ['nullable', Rule::in(self::SORT_ALLOWLIST)],
            'dir'        => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page'   => 'nullable|integer|min:1|max:100',
        ], [
            'payment_status.in' => 'Status pembayaran tidak valid.',
            'order_status.in'   => 'Status pemenuhan tidak valid.',
            'gateway.in'        => 'Gateway pembayaran tidak valid.',
            'sort.in'           => 'Urutan tidak valid.',
            'dir.in'            => 'Arah urutan tidak valid.',
        ]);

        $query = Booking::with([
            'user',
            'flight.airline',
            'flight.departureAirport',
            'flight.arrivalAirport',
            'returnFlight.airline',
            'returnFlight.departureAirport',
            'returnFlight.arrivalAirport',
        ]);

        // --- Pencarian server-side (terindeks pada booking_code & user) ---
        $search = $validated['search'] ?? null;
        if ($search !== null && $search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
            });
        }

        // --- Filter allowlist ---
        $paymentStatus = $validated['payment_status'] ?? null;
        $orderStatus = $validated['order_status'] ?? null;
        $gateway = $validated['gateway'] ?? null;
        $route = $validated['route'] ?? null;
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }
        if ($orderStatus) {
            $query->where('order_status', $orderStatus);
        }
        if ($gateway) {
            $query->whereHas('paymentAttempts', function ($q) use ($gateway) {
                $q->where('provider', $gateway);
            });
        }
        if ($route !== null && $route !== '') {
            $route = trim($route);
            $routeParts = array_values(array_filter(
                array_map('trim', explode('-', $route)),
                fn ($part) => $part !== ''
            ));

            $query->whereHas('flight', function ($q) use ($route, $routeParts) {
                if (count($routeParts) === 2) {
                    [$departurePart, $arrivalPart] = $routeParts;
                    $q->whereHas('departureAirport', function ($a) use ($departurePart) {
                        $a->where('iata_code', 'like', '%'.$departurePart.'%')
                            ->orWhere('city_name', 'like', '%'.$departurePart.'%');
                    })->whereHas('arrivalAirport', function ($a) use ($arrivalPart) {
                        $a->where('iata_code', 'like', '%'.$arrivalPart.'%')
                            ->orWhere('city_name', 'like', '%'.$arrivalPart.'%');
                    });

                    return;
                }

                $q->where(function ($f) use ($route) {
                    $f->whereHas('departureAirport', function ($a) use ($route) {
                        $a->where('iata_code', 'like', '%'.$route.'%')
                            ->orWhere('city_name', 'like', '%'.$route.'%');
                    })->orWhereHas('arrivalAirport', function ($a) use ($route) {
                        $a->where('iata_code', 'like', '%'.$route.'%')
                            ->orWhere('city_name', 'like', '%'.$route.'%');
                    });
                });
            });
        }
        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // --- Sortir allowlist ---
        $sort = $validated['sort'] ?? 'created_at';
        $dir = $validated['dir'] ?? 'desc';
        $query->orderBy($sort, $dir);

        $perPage = (int) ($validated['per_page'] ?? 25);

        $statsBaseQuery = clone $query;

        $bookings = $query->paginate($perPage)
            ->appends(request()->query());

        // Statistik dihitung dari query dasar (tanpa pagination) agar akurat.
        // Setiap agregat memakai clone bersih agar filter agregat sebelumnya
        // tidak termutasi ke agregat berikutnya.
        // orderBy tidak berpengaruh pada count/sum agregat.
        $totalOrders = (clone $statsBaseQuery)->count();
        $totalRevenue = (int) (clone $statsBaseQuery)
            ->where('payment_status', OrderStatusTransitionService::PAYMENT_PAID)
            ->sum('total_price');
        $pendingOrders = (int) (clone $statsBaseQuery)
            ->where('payment_status', OrderStatusTransitionService::PAYMENT_PENDING)
            ->count();
        $paidOrders = (int) (clone $statsBaseQuery)
            ->where('payment_status', OrderStatusTransitionService::PAYMENT_PAID)
            ->count();

        $stats = [
            'total_orders'    => $totalOrders,
            'total_revenue'   => $totalRevenue,
            'pending_orders'  => $pendingOrders,
            'paid_orders'     => $paidOrders,
        ];

        $now = Carbon::now();
        $hour = (int) $now->format('H');
        $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
        $icon = $hour < 11 ? 'sun' : ($hour < 15 ? 'clock' : ($hour < 18 ? 'sunset' : 'moon'));

        return view('admin.dashboard', compact(
            'bookings',
            'stats',
            'greeting',
            'icon',
            'validated'
        ));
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
            'returnFlight.airline',
            'returnFlight.departureAirport',
            'returnFlight.arrivalAirport',
            'passengers'
        ])->findOrFail($id);

        return view('admin.order-detail', compact('booking'));
    }

    /**
     * Memperbarui status pemenuhan tiket secara manual oleh admin.
     * Status pembayaran (payment_status) tidak boleh diubah melalui form ini;
     * hanya bisa berubah melalui webhook provider yang terverifikasi atau
     * aksi pembayaran manual terotorisasi terpisah.
     */
    public function updateStatus(UpdateOrderStatusRequest $request, $id, OrderStatusTransitionService $transitionService)
    {
        $validated = $request->validated();

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->order_status;
        $targetStatus = $validated['order_status'];

        $hasNotesInput = array_key_exists('admin_notes', $validated);
        $newNotes = $hasNotesInput ? $validated['admin_notes'] : $booking->admin_notes;
        $notesChanged = $hasNotesInput && ($newNotes !== $booking->admin_notes);

        $statusChanged = false;
        $statusRejected = false;

        if ($targetStatus !== $oldStatus) {
            $booking = $transitionService->transitionFulfillment(
                $booking,
                $targetStatus,
                (string) auth()->id(),
                $newNotes ?: "Status fulfillment diubah oleh admin dari {$oldStatus}.",
                'admin'
            );

            $statusChanged = ($booking->order_status === $targetStatus);
            $statusRejected = !$statusChanged;
        }

        if ($notesChanged) {
            $booking->update(['admin_notes' => $newNotes]);
        }

        if ($statusRejected) {
            $message = $notesChanged
                ? "Catatan admin disimpan, tetapi perubahan status dari {$oldStatus} ke {$targetStatus} tidak diizinkan."
                : "Perubahan status dari {$oldStatus} ke {$targetStatus} tidak diizinkan.";

            return back()->withErrors(['order_status' => $message]);
        }

        if ($statusChanged && $notesChanged) {
            return back()->with('success', 'Status pemenuhan tiket dan catatan admin berhasil diperbarui!');
        }

        if ($notesChanged) {
            return back()->with('success', 'Catatan admin berhasil disimpan!');
        }

        return back()->with('success', 'Status pemenuhan tiket berhasil diperbarui!');
    }

    /**
     * Memproses upload file PDF E-Tiket dari Maskapai
     */
    public function uploadTicket(UploadTicketRequest $request, $id)
    {
        $validated = $request->validated();

        $booking = Booking::findOrFail($id);
        $oldStatus = $booking->order_status;

        if ($request->file('ticket_file')) {
            if ($booking->ticket_file_path) {
                Storage::disk('private')->delete($booking->ticket_file_path);
            }

            $filePath = $request->file('ticket_file')->store('etickets', 'private');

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
