<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Jadwal & Harga — Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght=400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc; /* Slate 50 ultra clean */
        }
        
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

    @include('admin.header')

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

        <div class="pb-2">
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Flights & Price</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Kelola Jadwal & Harga</h1>
            <p class="text-xs text-slate-400 mt-0.5">Rilis jadwal penerbangan baru, atur konfigurasi kelas, dan modifikasi kluster harga tiket.</p>
        </div>

        <div id="formCard" class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm transition-all duration-300">
            <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                <i data-lucide="plus-circle" class="w-4 h-4 text-red-500"></i>
                <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Terbitkan Jadwal & Harga Baru</h2>
            </div>

            @if($errors->any())
                <div class="bg-red-50 text-red-700 p-4 rounded-xl text-xs font-bold border border-red-200 mb-6 shadow-xs">
                    <div class="flex items-center gap-2 mb-1.5">
                        <i data-lucide="alert-circle" class="w-4 h-4 text-red-500"></i>
                        <span>Gagal Menerbitkan Jadwal! Periksa kesalahan berikut:</span>
                    </div>
                    <ul class="list-disc list-inside font-semibold text-slate-600 pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 mb-6 flex items-center gap-2 shadow-xs">
                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <form action="{{ route('admin.flights.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Maskapai</label>
                    <div class="relative flex items-center">
                        <select name="airline_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}">{{ $airline->name }} ({{ $airline->iata_code }})</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor Penerbangan</label>
                    <input type="text" name="flight_number" placeholder="Contoh: GA-402" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kelas Armada</label>
                    <div class="relative flex items-center">
                        <select name="class"
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            <option value="Ekonomi">Ekonomi</option>
                            <option value="Business">Bisnis</option>
                            <option value="First Class">First Class</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Harga Tiket (IDR)</label>
                    <div class="relative flex items-center">
                        <span class="text-xs font-bold text-slate-400 absolute left-3.5 pointer-events-none">Rp</span>
                        <input type="number" name="price" placeholder="1250000" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl pl-9 pr-3.5 py-2.5 text-xs font-extrabold text-slate-900 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Ulangi Selama (Hari)</label>
                    <input type="number" name="repeat_days" value="1" min="1" max="60" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold text-slate-900 outline-none focus:bg-white focus:border-slate-900 transition">
                    <span class="text-[9px] text-slate-400 px-1 font-medium">1 = Hanya hari ini</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Dari (Asal Rute)</label>
                    <div class="relative flex items-center">
                        <select name="departure_airport_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->city_name }} ({{ $airport->iata_code }})</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Ke (Tujuan Rute)</label>
                    <div class="relative flex items-center">
                        <select name="arrival_airport_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->city_name }} ({{ $airport->iata_code }})</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Waktu Berangkat</label>
                    <input type="datetime-local" name="departure_time" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Waktu Tiba</label>
                    <input type="datetime-local" name="arrival_time" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Pesawat</label>
                    <input type="text" name="airplane_name" placeholder="Contoh: Boeing 737-800" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Sisa Kursi</label>
                    <input type="number" name="available_seats" placeholder="60" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 transition">
                </div>

                <div class="md:col-span-2 lg:col-span-4 flex justify-end mt-2">
                    <button type="submit"
                        class="bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-6 py-3 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center gap-2 cursor-pointer group">
                        <span>Terbitkan Jadwal & Harga</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white">
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.flights.index', ['tab' => 'active']) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition flex items-center gap-1.5 {{ $tab == 'active' ? 'bg-slate-950 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-600' }}">
                       <i data-lucide="calendar-check" class="w-3.5 h-3.5 {{ $tab == 'active' ? 'text-red-500' : 'text-slate-400' }}"></i>
                       <span>Katalog Aktif</span>
                    </a>
                    <a href="{{ route('admin.flights.index', ['tab' => 'expired']) }}" 
                       class="px-4 py-2 rounded-xl text-xs font-extrabold transition flex items-center gap-1.5 {{ $tab == 'expired' ? 'bg-slate-950 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-600' }}">
                       <i data-lucide="history" class="w-3.5 h-3.5 {{ $tab == 'expired' ? 'text-red-500' : 'text-slate-400' }}"></i>
                       <span>Riwayat Kedaluwarsa</span>
                    </a>
                </div>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50 border border-slate-100 px-3 py-1 rounded-full self-start sm:self-auto">
                    {{ count($flights) }} Rute Terjadwal
                </span>
            </div>

            <form action="{{ route('admin.flights.index') }}" method="GET" class="px-6 py-3 border-b border-slate-100 bg-slate-50/40 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 items-center">
                <!-- Menyimpan state tab aktif/expired saat submit filter -->
                <input type="hidden" name="tab" value="{{ $tab }}">

                <!-- 1. Search Input -->
                <div class="relative flex items-center">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3.5 pointer-events-none"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Penerbangan / Kota..."
                        class="w-full bg-white border border-slate-200 rounded-xl pl-9 pr-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <!-- 2. Filter Maskapai -->
                <div class="relative flex items-center">
                    <select name="filter_airline"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua Maskapai</option>
                        @foreach($airlines as $airline)
                            <option value="{{ $airline->id }}" {{ request('filter_airline') == $airline->id ? 'selected' : '' }}>
                                {{ $airline->name }}
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                </div>

                <!-- 3. Filter Kelas -->
                <div class="relative flex items-center">
                    <select name="filter_class"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua Kelas</option>
                        <option value="Ekonomi" {{ request('filter_class') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Bisnis" {{ request('filter_class') == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                        <option value="Business" {{ request('filter_class') == 'Business' ? 'selected' : '' }}>Business</option>
                        <option value="First Class" {{ request('filter_class') == 'First Class' ? 'selected' : '' }}>First Class</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                </div>

                <!-- 4. Filter Status Master Data (Aktif / Nonaktif / Arsip) -->
                <div class="relative flex items-center">
                    <select name="filter_status"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('filter_status') == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('filter_status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        <option value="archived" {{ request('filter_status') == 'archived' ? 'selected' : '' }}>Arsip</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                </div>

                <!-- 4. Filter Tanggal Keberangkatan -->
                <div class="relative flex items-center">
                    <input type="date" name="filter_date" value="{{ request('filter_date') }}"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-slate-600 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <!-- 5. Tombol Aksi -->
                <div class="flex items-center gap-2">
                    <button type="submit" class="flex-1 bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs py-2 rounded-xl transition active:scale-95 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer">
                        <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                        <span>Terapkan</span>
                    </button>
                    
                    <!-- Tombol Reset (Hanya muncul jika ada filter yang aktif) -->
                    @if(request()->hasAny(['search', 'filter_airline', 'filter_class', 'filter_status', 'filter_date']))
                        <a href="{{ route('admin.flights.index', ['tab' => $tab]) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold text-xs p-2 rounded-xl transition active:scale-95 flex items-center justify-center cursor-pointer" title="Reset Filter">
                            <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                        </a>
                    @endif
                </div>
            </form>

            <div class="overflow-x-auto w-full">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-4 px-6">Maskapai & No</th>
                            <th class="py-4 px-6">Rute Penerbangan</th>
                            <th class="py-4 px-6">Jadwal Operasional (WIB)</th>
                            <th class="py-4 px-6">Kelas</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-center">Dependensi</th>
                            <th class="py-4 px-6">Harga Bersih</th>
                            <th class="py-4 px-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                        @foreach($flights as $f)
                            <tr class="hover:bg-slate-50/50 transition duration-150 {{ $tab == 'expired' ? 'opacity-70 bg-slate-50/30' : '' }}">
                                <td class="py-4 px-6 flex items-center gap-3">
                                    <div class="w-10 h-10 bg-white border border-slate-100 rounded-xl p-1.5 flex items-center justify-center shadow-sm">
                                        <img src="{{ asset('storage/' . $f->airline->logo_path) }}" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <span class="block font-bold text-slate-900 text-sm tracking-tight">{{ $f->airline->name }}</span>
                                        <span class="bg-red-50 text-red-500 font-extrabold font-mono text-[10px] px-2 py-0.5 rounded mt-0.5 inline-block">{{ $f->flight_number }}</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-1.5 text-sm font-extrabold text-slate-900">
                                        <span>{{ $f->departureAirport->iata_code }}</span>
                                        <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                                        <span>{{ $f->arrivalAirport->iata_code }}</span>
                                    </div>
                                    <span class="block text-[10px] font-medium text-slate-400 mt-0.5 tracking-tight">
                                        {{ $f->departureAirport->city_name }} ke {{ $f->arrivalAirport->city_name }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <div class="flex flex-col gap-1 text-slate-700 font-semibold">
                                        <div class="flex items-center gap-1.5">
                                            <i data-lucide="plane-takeoff" class="w-3.5 h-3.5 text-slate-400"></i>
                                            <span>{{ \Carbon\Carbon::parse($f->departure_time)->format('d M Y, H:i') }}</span>
                                        </div>
                                        <div class="flex items-center gap-1.5 text-slate-400 font-medium text-[11px]">
                                            <i data-lucide="plane-landing" class="w-3.5 h-3.5 text-slate-300"></i>
                                            <span>{{ \Carbon\Carbon::parse($f->arrival_time)->format('d M Y, H:i') }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="bg-slate-100 text-slate-700 border border-slate-200/50 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                        {{ $f->class }}
                                    </span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider
                                        {{ $f->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($f->status === 'inactive' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                        {{ ucfirst($f->status) }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <?php
                                    $depCount = $f->bookings()->count() + $f->returnBookings()->count();
                                    $holdCount = $f->seatHolds()->active()->count();
                                    $locked = $f->isLockedByBookings();
                                    ?>
                                    <span class="font-mono text-slate-500">{{ $depCount }}</span>
                                    <span class="text-[9px] text-slate-400 block">booking / {{ $holdCount }} hold</span>
                                </td>
                                <td class="py-4 px-6 font-extrabold text-slate-900 text-sm tracking-tight">
                                    <span class="text-slate-400 text-xs font-normal mr-0.5">IDR</span>{{ number_format($f->price, 0, ',', '.') }}
                                </td>
                                <td class="py-4 px-6 text-center">
                                    <div class="flex items-center justify-center gap-1">
                                        <button type="button"
                                            data-action="duplicate"
                                            data-id="{{ $f->id }}"
                                            data-airline="{{ $f->airline_id }}"
                                            data-number="{{ $f->flight_number }}"
                                            data-class="{{ $f->class }}"
                                            data-price="{{ $f->price }}"
                                            data-dep="{{ $f->departure_airport_id }}"
                                            data-arr="{{ $f->arrival_airport_id }}"
                                            data-plane="{{ $f->airplane_name }}"
                                            data-seats="{{ $f->available_seats }}"
                                            class="inline-flex items-center bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-500 text-slate-700 hover:text-emerald-700 text-[10px] font-bold px-2.5 py-1.5 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Duplikat ke form atas">
                                            <i data-lucide="copy" class="w-3 h-3"></i>
                                        </button>

                                        <a href="{{ route('admin.flights.edit', $f->id) }}"
                                            class="inline-flex items-center bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[10px] font-bold px-3 py-1.5 rounded-xl transition active:scale-95 shadow-xs" title="Edit">
                                            Edit
                                        </a>

                                        @if(!$locked)
                                            @if($f->status === 'archived' || $f->status === 'inactive')
                                                <form action="{{ route('admin.flights.pulihkan', $f->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="pulihkan" data-id="{{ $f->id }}"
                                                        class="inline-flex items-center bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Pulihkan">
                                                        <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.flights.nonaktifkan', $f->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="nonaktifkan" data-id="{{ $f->id }}"
                                                        class="inline-flex items-center bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Nonaktifkan">
                                                        <i data-lucide="pause" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.flights.arsipkan', $f->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="arsipkan" data-id="{{ $f->id }}"
                                                        class="inline-flex items-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Arsipkan">
                                                        <i data-lucide="archive" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <button type="button" data-action="hapus" data-id="{{ $f->id }}" data-name="{{ $f->flight_number }}"
                                                class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-[10px] font-bold px-2.5 py-1 rounded-xl transition-all duration-200 active:scale-95 shadow-xs cursor-pointer" title="Hapus">
                                                <i data-lucide="trash-2" class="w-3 h-3"></i>
                                            </button>
                                        @else
                                            <button type="button" disabled
                                                class="inline-flex items-center bg-slate-100 border border-slate-200 text-slate-400 text-[10px] font-bold px-2.5 py-1 rounded-xl" title="Terkunci (memiliki booking/hold aktif)">
                                                <i data-lucide="lock" class="w-3 h-3"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        
                        @if(count($flights) == 0)
                            <tr>
                                <td colspan="8" class="text-center py-12 text-slate-400 font-semibold">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i data-lucide="package-open" class="w-6 h-6 text-slate-300"></i>
                                        <span>Belum ada manifest penerbangan pada kategori ini.</span>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
            @if($flights instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="px-6 py-4 border-t border-slate-100 bg-white">
                    {{ $flights->appends(request()->query())->links() }}
                </div>
            @endif
        </div>

    </main>

    <div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" onclick="closeDeleteModal()"></div>
        
        <div class="bg-white border border-slate-100 rounded-2xl w-full max-w-md p-6 shadow-xl relative z-10 transform scale-95 transition-all duration-200 flex flex-col gap-4">
            <div class="flex items-start gap-3.5">
                <div class="bg-red-50 border border-red-100 text-red-500 p-2.5 rounded-xl">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Hapus Jadwal Penerbangan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin menghapus manifest jadwal terbang <span id="modalFlightNumber" class="font-bold text-slate-900"></span>? Konsumen yang telah melakukan booking pada rute ini dapat kehilangan data manifes.
                    </p>
                </div>
            </div>
            
            <div class="flex items-center justify-end gap-2.5 mt-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeDeleteModal()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Batalkan
                </button>
                <button type="button" id="confirmDeleteBtn"
                    class="bg-red-500 hover:bg-red-600 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition active:scale-95 cursor-pointer">
                    Ya, Hapus Jadwal
                </button>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();

        let activeFormId = null;

        // Tombol aksi menggunakan data-* attribute (hindari interpolasi string ke JavaScript).
        document.querySelectorAll('button[data-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var action = btn.getAttribute('data-action');
                var id = btn.getAttribute('data-id');
                var name = btn.getAttribute('data-name') || '';
                var form = btn.closest('form');

                if (action === 'duplicate') {
                    duplicateFlightFromButton(btn);
                    return;
                }

                if (action === 'hapus') {
                    activeFormId = 'delete-form-' + id;
                    document.getElementById('modalFlightNumber').innerText = name;
                    var modal = document.getElementById('deleteModal');
                    modal.classList.remove('hidden');
                    setTimeout(function () {
                        modal.querySelector('.transform').classList.remove('scale-95');
                        modal.querySelector('.transform').classList.add('scale-100');
                    }, 10);
                    return;
                }

                // Nonaktifkan / Arsipkan / Pulihkan: submit form terkait
                if (form) {
                    form.submit();
                }
            });
        });

        // FUNGSI DUPLIKAT KE FORM ATAS (membaca data dari data-* attribute)
        function duplicateFlightFromButton(btn) {
            // 1. Scroll mulus ke atas
            window.scrollTo({ top: 0, behavior: 'smooth' });

            // 2. Isi nilai ke form dari data-* attribute
            document.querySelector('select[name="airline_id"]').value = btn.getAttribute('data-airline');
            document.querySelector('input[name="flight_number"]').value = btn.getAttribute('data-number');
            document.querySelector('select[name="class"]').value = btn.getAttribute('data-class');
            document.querySelector('input[name="price"]').value = btn.getAttribute('data-price');
            document.querySelector('select[name="departure_airport_id"]').value = btn.getAttribute('data-dep');
            document.querySelector('select[name="arrival_airport_id"]').value = btn.getAttribute('data-arr');
            document.querySelector('input[name="airplane_name"]').value = btn.getAttribute('data-plane');
            document.querySelector('input[name="available_seats"]').value = btn.getAttribute('data-seats');

            // 3. Reset ulangi hari ke 1 dan kosongkan tanggal agar admin mengisi jadwal baru
            document.querySelector('input[name="repeat_days"]').value = 1;
            document.querySelector('input[name="departure_time"]').value = '';
            document.querySelector('input[name="arrival_time"]').value = '';
            document.querySelector('input[name="departure_time"]').focus();

            // 4. Efek visual animasi highlight pada form box
            const formCard = document.getElementById('formCard');
            formCard.classList.add('ring-4', 'ring-emerald-400/50', 'bg-emerald-50/10');
            setTimeout(() => {
                formCard.classList.remove('ring-4', 'ring-emerald-400/50', 'bg-emerald-50/10');
            }, 1500);
        }

        function closeDeleteModal() {
            const modal = document.getElementById('deleteModal');
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                activeFormId = null;
            }, 150);
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
            if (activeFormId) {
                document.getElementById(activeFormId).submit();
            }
        });
    </script>
</body>

</html>