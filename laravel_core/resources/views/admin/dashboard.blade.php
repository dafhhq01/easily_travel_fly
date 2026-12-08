<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — Easily Travel Fly</title>
    <!-- Tailwind CSS v4 -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            /* Slate 50 ultra clean ala Saledash */
        }

        /* Custom scrollbar untuk tabel data padat */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col">

    <!-- HEADER NAVIGATION -->
    @include('admin.header')

    <!-- MAIN DASHBOARD CONTENT -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

        <!-- BREADCRUMB & HEADER TITLE -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
            <div>
                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    <span>Admin Panel</span>
                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                    <span class="text-slate-500">Overview</span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1 flex items-center gap-3">
                    <i data-lucide="{{ $icon }}" class="w-7 h-7 text-slate-500"></i>
                    {{ $greeting }}, {{ auth()->user()->name }}!
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Berikut data operasional sirkulasi tiket dan transaksi masuk
                    hari ini.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 hover:text-slate-900 text-xs font-bold px-4 py-2.5 rounded-full transition shadow-xs cursor-pointer">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-slate-500"></i> Muat Ulang
                </a>
            </div>
        </div>

        <!-- STATISTICS GRID (SMOOTH SHADOW PILL-STYLE ACCENT) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

            <!-- Card: Total Pesanan -->
            <div
                class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between shadow-xs hover:shadow-md transition-all duration-300">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Pesanan</p>
                    <p class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['total_orders'] }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 text-slate-400">
                    <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- Card: Total Omset -->
            <div
                class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between shadow-xs hover:shadow-md transition-all duration-300">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Omset Sukses</p>
                    <p class="text-xl md:text-2xl font-extrabold tracking-tight text-emerald-600">
                        IDR {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </p>
                </div>
                <div
                    class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center border border-emerald-100 text-emerald-600">
                    <i data-lucide="dollar-sign" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- Card: Belum Bayar -->
            <div
                class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between shadow-xs hover:shadow-md transition-all duration-300">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Belum Bayar</p>
                    <p class="text-3xl font-extrabold tracking-tight text-amber-500">{{ $stats['pending_orders'] }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center border border-amber-100 text-amber-500">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- Card: Siap Diproses -->
            <div
                class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between shadow-xs hover:shadow-md transition-all duration-300">
                <div class="space-y-1.5">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Siap Diproses</p>
                    <p class="text-3xl font-extrabold tracking-tight text-sky-600">{{ $stats['paid_orders'] }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-sky-50 rounded-xl flex items-center justify-center border border-sky-100 text-sky-600">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- FILTER & PENCARIAN -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-4">
                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    <i data-lucide="filter" class="w-3 h-3"></i>
                    <span>Filter Transaksi</span>
                </div>
                <span class="text-xs text-slate-500 font-medium">
                    Hasil: <strong>{{ $bookings->total() }}</strong> data
                </span>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}"
                class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 items-end">
                @csrf

                <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-3">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Pencarian</label>
                    <div class="relative flex items-center">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3.5 pointer-events-none"></i>
                        <input type="text" name="search" value="{{ $validated['search'] ?? '' }}"
                            placeholder="Kode booking, nama, atau email pemesan"
                            class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                    </div>
                    <p class="text-[9px] text-slate-400">Cari kode booking, nama, atau email pemesan.</p>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Status Pembayaran</label>
                    <select name="payment_status"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua</option>
                        @foreach (App\Http\Controllers\Admin\DashboardController::PAYMENT_STATUS_ALLOWLIST as $status)
                            <option value="{{ $status }}" {{ ($validated['payment_status'] ?? '') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Status Pemenuhan</label>
                    <select name="order_status"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua</option>
                        @foreach (App\Http\Controllers\Admin\DashboardController::ORDER_STATUS_ALLOWLIST as $status)
                            <option value="{{ $status }}" {{ ($validated['order_status'] ?? '') === $status ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Gateway</label>
                    <select name="gateway"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua</option>
                        @foreach (App\Http\Controllers\Admin\DashboardController::GATEWAY_ALLOWLIST as $gateway)
                            <option value="{{ $gateway }}" {{ ($validated['gateway'] ?? '') === $gateway ? 'selected' : '' }}>
                                {{ ucfirst($gateway) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Rute</label>
                    <input type="text" name="route" value="{{ $validated['route'] ?? '' }}"
                        placeholder="Contoh: CGK-DPS"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Dari Tanggal</label>
                    <input type="date" name="date_from" value="{{ $validated['date_from'] ?? '' }}"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Sampai Tanggal</label>
                    <input type="date" name="date_to" value="{{ $validated['date_to'] ?? '' }}"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5 lg:col-span-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Urutkan Berdasar</label>
                    <select name="sort"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach (App\Http\Controllers\Admin\DashboardController::SORT_ALLOWLIST as $sort)
                            <option value="{{ $sort }}" {{ ($validated['sort'] ?? 'created_at') === $sort ? 'selected' : '' }}>
                                {{ ucfirst(str_replace('_', ' ', $sort)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-1.5 lg:col-span-2">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Arah</label>
                    <select name="dir"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="desc" {{ ($validated['dir'] ?? 'desc') === 'desc' ? 'selected' : '' }}>Terbaru</option>
                        <option value="asc" {{ ($validated['dir'] ?? 'desc') === 'asc' ? 'selected' : '' }}>Terlama</option>
                    </select>
                </div>

                <div class="lg:col-span-2 flex items-end gap-2">
                    <button type="submit"
                        class="w-full bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs py-2.5 rounded-xl transition active:scale-95 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                        <span>Terapkan</span>
                    </button>

                    @if(request()->filled(['search', 'payment_status', 'order_status', 'gateway', 'route', 'date_from', 'date_to']))
                        <a href="{{ route('admin.dashboard') }}"
                            class="w-full bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs py-2.5 rounded-xl transition active:scale-95 flex items-center justify-center gap-1.5 cursor-pointer" title="Reset Filter">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                            <span>Reset Filter</span>
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- DATA CONTAINER: INCOMING TRANSACTIONS -->
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Daftar Transaksi Masuk</h2>
                </div>
                <span
                    class="text-xs text-slate-400 font-medium bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Server-side
                </span>
            </div>

            <!-- Responsive Table Element -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-6 font-bold sortable {{ $validated['sort'] ?? 'created_at' === 'booking_code' ? 'font-extrabold text-slate-900' : '' }}">Kode Booking</th>
                            <th class="py-4 px-6 font-bold">Pemesan</th>
                            <th class="py-4 px-6 font-bold">Rute & Maskapai</th>
                            <th class="py-4 px-6 font-bold sortable">Total Bayar</th>
                            <th class="py-4 px-6 font-bold sortable">Status Pembayaran</th>
                            <th class="py-4 px-6 font-bold sortable">Status Pemenuhan</th>
                            <th class="py-4 px-6 font-bold sortable">Tanggal</th>
                            <th class="py-4 px-6 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($bookings as $b)
                            <tr class="hover:bg-slate-50/50 transition duration-150">
                                <!-- Kode Booking -->
                                <td class="py-4 px-6 font-mono font-bold text-red-500 tracking-wider text-sm">
                                    {{ $b->booking_code }}
                                </td>

                                <!-- Pemesan -->
                                <td class="py-4 px-6">
                                    <div class="font-bold text-slate-900">{{ $b->user->name }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5 font-normal">{{ $b->user->email }}</div>
                                </td>

                                <!-- Rute -->
                                <td class="py-4 px-6">
                                    <div class="font-semibold text-slate-800">{{ $b->flight->airline->name }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1 font-mono">
                                        {{ $b->flight->departureAirport->iata_code }}
                                        <span class="text-slate-300">→</span>
                                        {{ $b->flight->arrivalAirport->iata_code }}
                                    </div>
                                </td>

                                <!-- Harga -->
                                <td class="py-4 px-6 font-extrabold text-slate-900 font-mono text-sm">
                                    IDR {{ number_format($b->total_price, 0, ',', '.') }}
                                </td>

                                <!-- Status Badge Pembayaran -->
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border
                                                {{ $b->payment_status === 'paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200/60' : '' }}
                                                {{ $b->payment_status === 'pending' ? 'bg-amber-50 text-amber-700 border-amber-200/60' : '' }}
                                                {{ $b->payment_status === 'failed' ? 'bg-red-50 text-red-700 border-red-200/60' : '' }}
                                                {{ $b->payment_status === 'refunded' ? 'bg-slate-100 text-slate-700 border-slate-200' : '' }}
                                            ">
                                        {{ ucfirst($b->payment_status) }}
                                    </span>
                                </td>

                                <!-- Status Pemenuhan -->
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border border-slate-200 bg-slate-50 text-slate-500">
                                        {{ ucfirst(str_replace('_', ' ', $b->order_status)) }}
                                    </span>
                                </td>

                                <!-- Tanggal -->
                                <td class="py-4 px-6 font-mono text-[11px] text-slate-500">
                                    {{ \Carbon\Carbon::parse($b->created_at)->format('d M Y, H:i') }}
                                </td>

                                <!-- Action Button -->
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.order.show', $b->id) }}"
                                        class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition-all duration-200 active:scale-95 shadow-xs">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            @if($bookings->total() === 0 && $bookings->currentPage() === 1)
                                <tr>
                                    <td colspan="8" class="text-center py-14 text-slate-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i data-lucide="inbox" class="w-6 h-6 text-slate-300"></i>
                                            <p class="text-xs font-semibold">Belum ada transaksi masuk dari pembeli.</p>
                                            <p class="text-[9px] text-slate-400">Database transaksi masih kosong.</p>
                                        </div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="8" class="text-center py-14 text-slate-400">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i data-lucide="search-x" class="w-6 h-6 text-slate-300"></i>
                                            <p class="text-xs font-semibold">Tidak ada hasil yang cocok dengan filter.</p>
                                            <p class="text-[9px] text-slate-400">Coba ubah atau reset filter pencarian.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination dengan parameter filter tetap dibawa -->
            @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="px-6 py-4 border-t border-slate-100 bg-white flex items-center justify-between">
                    <div class="text-xs text-slate-500">
                        Menampilkan {{ $bookings->firstItem() ?? 0 }} hingga {{ $bookings->lastItem() ?? 0 }}
                        dari {{ $bookings->total() }} data
                    </div>
                    <div>
                        <?php
                        $queryParams = request()->query();
                        unset($queryParams['page']);
                        ?>
                        {{ $bookings->appends($queryParams)->links() }}
                    </div>
                </div>
            @endif
        </div>

    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
