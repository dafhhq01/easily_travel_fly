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
                    <i data-lucide="{{ $icon }}" class="w-7 h-7 {{ $color }}"></i>
                    {{ $greeting }}, {{ auth()->user()->name }}!
                </h1>
                <p class="text-xs text-slate-400 mt-0.5">Berikut data operasional sirkulasi tiket dan transaksi masuk
                    hari ini.</p>
            </div>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 hover:text-slate-900 text-xs font-bold px-4 py-2.5 rounded-full transition shadow-xs cursor-pointer">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-red-500"></i> Sync Data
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

        <!-- DATA CONTAINER: INCOMING TRANSACTIONS -->
        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden mt-2">

            <!-- Table Header -->
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between bg-white">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Daftar Transaksi Masuk</h2>
                </div>
                <span
                    class="text-xs text-slate-400 font-medium bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Live Update
                </span>
            </div>

            <!-- Responsive Table Element -->
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr
                            class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-6 font-bold">Kode Booking</th>
                            <th class="py-4 px-6 font-bold">Pemesan</th>
                            <th class="py-4 px-6 font-bold">Rute & Maskapai</th>
                            <th class="py-4 px-6 font-bold">Total Bayar</th>
                            <th class="py-4 px-6 font-bold">Status</th>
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

                                <!-- Status Badge (SaaS Round Pill Standard) -->
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[9px] font-bold uppercase tracking-wider border
                                                {{ $b->order_status == 'Paid' ? 'bg-emerald-50 text-emerald-700 border-emerald-200/60' : '' }}
                                                {{ $b->order_status == 'Pending Payment' ? 'bg-amber-50 text-amber-700 border-amber-200/60' : '' }}
                                                {{ $b->order_status == 'Processing' ? 'bg-sky-50 text-sky-700 border-sky-200/60' : '' }}
                                                {{ $b->order_status == 'Completed' ? 'bg-slate-100 text-slate-700 border-slate-200' : '' }}
                                                {{ $b->order_status == 'Cancelled' ? 'bg-red-50 text-red-700 border-red-200/60' : '' }}
                                            ">
                                        {{ $b->order_status }}
                                    </span>
                                </td>

                                <!-- Action Button (Pill Shape Custom Red/White Interaction) -->
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.order.show', $b->id) }}"
                                        class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition-all duration-200 active:scale-95 shadow-xs">
                                        Manage
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i data-lucide="folder-open" class="w-6 h-6 text-slate-300"></i>
                                        <p class="text-xs font-semibold">Belum ada transaksi masuk dari pembeli.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>