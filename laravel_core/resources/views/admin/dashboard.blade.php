<x-layouts.admin title="Admin Dashboard — Easily Travel Fly">

    @php
        $hasActiveFilter = request()->anyFilled([
            'search',
            'payment_status',
            'order_status',
            'gateway',
            'route',
            'date_from',
            'date_to',
        ])
        || (request()->filled('sort') && request('sort') !== 'created_at')
        || (request()->filled('dir') && request('dir') !== 'desc');
    @endphp

    <!-- BREADCRUMB & HEADER TITLE -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Overview</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1 flex items-center gap-3">
                <i data-lucide="{{ $icon }}" class="w-7 h-7 text-slate-500 flex-shrink-0"></i>
                <span>{{ $greeting }}, {{ auth()->user()->name }}!</span>
            </h1>
            <p class="text-xs text-slate-400 mt-0.5">Berikut data operasional sirkulasi tiket dan transaksi masuk hari ini.</p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 bg-white border border-slate-200/80 hover:bg-slate-50 text-slate-700 hover:text-slate-900 text-xs font-bold px-4 py-2.5 rounded-full transition shadow-xs cursor-pointer whitespace-nowrap">
                <i data-lucide="refresh-cw" class="w-3.5 h-3.5 text-red-500"></i>
                <span>Muat Ulang</span>
            </a>
        </div>
    </div>

    <!-- STATISTICS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between gap-4 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="space-y-1.5 min-w-0">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Pesanan</p>
                <p class="text-3xl font-extrabold tracking-tight text-slate-900">{{ $stats['total_orders'] }}</p>
            </div>
            <div class="w-12 h-12 bg-slate-50 rounded-xl flex items-center justify-center border border-slate-100 text-slate-400 flex-shrink-0">
                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between gap-4 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="space-y-1.5 min-w-0">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Omset Sukses</p>
                <p class="text-xl font-extrabold tracking-tight text-emerald-600 whitespace-nowrap">
                    IDR {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </p>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center border border-emerald-100 text-emerald-600 flex-shrink-0">
                <i data-lucide="dollar-sign" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between gap-4 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="space-y-1.5 min-w-0">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Belum Bayar</p>
                <p class="text-3xl font-extrabold tracking-tight text-amber-500">{{ $stats['pending_orders'] }}</p>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center border border-amber-100 text-amber-500 flex-shrink-0">
                <i data-lucide="clock" class="w-5 h-5"></i>
            </div>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl p-6 flex items-center justify-between gap-4 shadow-xs hover:shadow-md transition-all duration-300">
            <div class="space-y-1.5 min-w-0">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Siap Diproses</p>
                <p class="text-3xl font-extrabold tracking-tight text-sky-600">{{ $stats['paid_orders'] }}</p>
            </div>
            <div class="w-12 h-12 bg-sky-50 rounded-xl flex items-center justify-center border border-sky-100 text-sky-600 flex-shrink-0">
                <i data-lucide="layers" class="w-5 h-5"></i>
            </div>
        </div>
    </div>

    <!-- FILTER & PENCARIAN -->
    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4 pb-3 border-b border-slate-100">
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                <span>Filter Transaksi</span>
            </div>
            <span class="text-xs text-slate-500 font-medium">
                Hasil: <strong>{{ $bookings->total() }}</strong> data
            </span>
        </div>

        <form method="GET" action="{{ route('admin.dashboard') }}"
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">

            <!-- Baris 1 -->
            <div class="flex flex-col gap-1.5 sm:col-span-2 lg:col-span-2">
                <label for="filter-search" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Pencarian</label>
                <div class="relative flex items-center">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 pointer-events-none"></i>
                    <input id="filter-search" type="text" name="search" value="{{ $validated['search'] ?? '' }}"
                        placeholder="Kode booking, nama, atau email..."
                        class="w-full h-10 bg-white border border-slate-200 rounded-xl pl-9 pr-3 text-xs font-semibold text-slate-800 placeholder:text-slate-400 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-payment" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Status Pembayaran</label>
                <select id="filter-payment" name="payment_status"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition cursor-pointer">
                    <option value="">Semua</option>
                    @foreach (App\Http\Controllers\Admin\DashboardController::PAYMENT_STATUS_ALLOWLIST as $status)
                        <option value="{{ $status }}" {{ ($validated['payment_status'] ?? '') === $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-order" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Status Pemenuhan</label>
                <select id="filter-order" name="order_status"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition cursor-pointer">
                    <option value="">Semua</option>
                    @foreach (App\Http\Controllers\Admin\DashboardController::ORDER_STATUS_ALLOWLIST as $status)
                        <option value="{{ $status }}" {{ ($validated['order_status'] ?? '') === $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-gateway" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Gateway</label>
                <select id="filter-gateway" name="gateway"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition cursor-pointer">
                    <option value="">Semua</option>
                    @foreach (App\Http\Controllers\Admin\DashboardController::GATEWAY_ALLOWLIST as $gateway)
                        <option value="{{ $gateway }}" {{ ($validated['gateway'] ?? '') === $gateway ? 'selected' : '' }}>
                            {{ ucfirst($gateway) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-route" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Rute</label>
                <input id="filter-route" type="text" name="route" value="{{ $validated['route'] ?? '' }}"
                    placeholder="Contoh: CGK-DPS"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-800 placeholder:text-slate-400 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <!-- Baris 2 -->
            <div class="flex flex-col gap-1.5">
                <label for="filter-from" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Dari Tanggal</label>
                <input id="filter-from" type="date" name="date_from" value="{{ $validated['date_from'] ?? '' }}"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-to" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Sampai Tanggal</label>
                <input id="filter-to" type="date" name="date_to" value="{{ $validated['date_to'] ?? '' }}"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-sort" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Urutkan Berdasar</label>
                <select id="filter-sort" name="sort"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition cursor-pointer">
                    @foreach (App\Http\Controllers\Admin\DashboardController::SORT_ALLOWLIST as $sort)
                        <option value="{{ $sort }}" {{ ($validated['sort'] ?? 'created_at') === $sort ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $sort)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filter-dir" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Arah</label>
                <select id="filter-dir" name="dir"
                    class="w-full h-10 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-700 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition cursor-pointer">
                    <option value="desc" {{ ($validated['dir'] ?? 'desc') === 'desc' ? 'selected' : '' }}>Terbaru</option>
                    <option value="asc" {{ ($validated['dir'] ?? 'desc') === 'asc' ? 'selected' : '' }}>Terlama</option>
                </select>
            </div>

            <div class="sm:col-span-2 lg:col-span-2 flex items-center gap-2">
                <button type="submit"
                    class="flex-1 h-10 bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs px-4 rounded-xl transition active:scale-95 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                    <span>Terapkan</span>
                </button>

                @if ($hasActiveFilter)
                    <a href="{{ route('admin.dashboard') }}"
                        class="h-10 inline-flex items-center justify-center gap-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 rounded-xl transition active:scale-95 cursor-pointer whitespace-nowrap"
                        title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- DATA CONTAINER: INCOMING TRANSACTIONS -->
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between gap-3 bg-white">
            <div class="flex items-center gap-2">
                <div class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></div>
                <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Daftar Transaksi Masuk</h2>
            </div>
            <span class="text-xs text-slate-400 font-medium bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full flex items-center gap-1.5 whitespace-nowrap">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Live Update
            </span>
        </div>

        <x-responsive-table caption="Daftar transaksi masuk dengan status pembayaran dan pemenuhan">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-4 px-5 font-bold whitespace-nowrap sortable {{ ($validated['sort'] ?? 'created_at') === 'booking_code' ? 'font-extrabold text-slate-900' : '' }}">Kode Booking</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap">Pemesan</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap">Rute & Maskapai</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap sortable">Total Bayar</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap sortable">Status Pembayaran</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap sortable">Status Pemenuhan</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap sortable">Tanggal</th>
                    <th class="py-4 px-5 font-bold whitespace-nowrap text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 text-xs">
                @forelse($bookings as $b)
                    <tr class="hover:bg-slate-50/50 transition duration-150">
                        <td class="py-4 px-5 font-mono font-bold text-red-500 tracking-wider text-xs whitespace-nowrap">
                            {{ $b->booking_code }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="font-bold text-slate-900">{{ $b->user?->name ?? $b->contact_name ?? '-' }}</div>
                            <div class="text-[11px] text-slate-400 mt-0.5 font-normal">{{ $b->user?->email ?? $b->contact_email ?? '-' }}</div>
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="font-semibold text-slate-800 flex items-center gap-1.5">
                                <span>{{ $b->flight?->airline?->name ?? '-' }}</span>
                                @if($b->trip_type === 'multi_city')
                                    <span class="text-[9px] font-bold bg-amber-50 border border-amber-100 text-amber-600 px-1.5 py-0.5 rounded uppercase tracking-wider">Multi-City</span>
                                @endif
                            </div>
                            <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1 font-mono">
                                @if($b->trip_type === 'multi_city')
                                    <span class="text-[9px] font-bold text-slate-400 uppercase">Rute 1</span>
                                @endif
                                {{ $b->flight?->departureAirport?->iata_code ?? '?' }}
                                <span class="text-slate-300">→</span>
                                {{ $b->flight?->arrivalAirport?->iata_code ?? '?' }}
                            </div>
                            @if($b->trip_type === 'multi_city' && $b->returnFlight)
                                <div class="text-[11px] text-slate-400 mt-0.5 flex items-center gap-1 font-mono">
                                    <span class="text-[9px] font-bold text-blue-500 uppercase">Rute 2</span>
                                    {{ $b->returnFlight->departureAirport?->iata_code ?? '?' }}
                                    <span class="text-slate-300">→</span>
                                    {{ $b->returnFlight->arrivalAirport?->iata_code ?? '?' }}
                                </div>
                            @endif
                        </td>

                        <td class="py-4 px-5 font-extrabold text-slate-900 font-mono text-xs whitespace-nowrap">
                            IDR {{ number_format($b->total_price, 0, ',', '.') }}
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <x-status-badge :status="$b->payment_status" size="sm" />
                        </td>

                        <td class="py-4 px-5 whitespace-nowrap">
                            <x-status-badge :status="$b->order_status" size="sm" />
                        </td>

                        <td class="py-4 px-5 font-mono text-[11px] text-slate-500 whitespace-nowrap">
                            {{ \Carbon\Carbon::parse($b->created_at)->format('d M Y, H:i') }}
                        </td>

                        <td class="py-4 px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.order.show', $b->id) }}"
                                class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-xs font-bold px-4 py-2 rounded-full transition-all duration-200 active:scale-95 shadow-xs">
                                Manage
                            </a>
                        </td>
                    </tr>
                @empty
                    @if($bookings->total() === 0 && $bookings->currentPage() === 1 && !$hasActiveFilter)
                        <tr>
                            <td colspan="8" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="folder-open" class="w-6 h-6 text-slate-300"></i>
                                    <p class="text-xs font-semibold text-slate-600">Belum ada transaksi masuk dari pembeli.</p>
                                    <p class="text-[11px] text-slate-400">Database transaksi masih kosong.</p>
                                </div>
                            </td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="8" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="search-x" class="w-6 h-6 text-slate-300"></i>
                                    <p class="text-xs font-semibold text-slate-600">Tidak ada hasil yang cocok dengan filter.</p>
                                    <p class="text-[11px] text-slate-400">Coba ubah atau reset filter pencarian.</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                @endforelse
            </tbody>
        </x-responsive-table>

        @if($bookings instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="px-6 py-4 border-t border-slate-100 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-slate-500">
                    Menampilkan <strong class="text-slate-700">{{ $bookings->firstItem() ?? 0 }}</strong> hingga
                    <strong class="text-slate-700">{{ $bookings->lastItem() ?? 0 }}</strong>
                    dari <strong class="text-slate-700">{{ $bookings->total() }}</strong> data
                </div>
                <div>
                    @php
                        $queryParams = request()->query();
                        unset($queryParams['page']);
                    @endphp
                    {{ $bookings->appends($queryParams)->links() }}
                </div>
            </div>
        @endif
    </div>

</x-layouts.admin>