<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian Penerbangan — Easily Travel Fly</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            /* Slate 50 solid clean */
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

        /* State transisi navbar memutih padat saat di-scroll */
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        /* FIX LOGO & TEXT: Paksa span di dalam logo ikut menjadi gelap */
        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
            /* slate-900 */
        }

        /* FIX ICON LOGO */
        .nav-scrolled .nav-icon {
            color: #ef4444 !important;
            /* red-500 */
        }

        /* FIX TOMBOL UBAH PENCARIAN */
        .nav-scrolled .nav-search-btn {
            background: #f1f5f9 !important;
            /* slate-100 */
            border-color: #e2e8f0 !important;
            /* slate-200 */
            color: #334155 !important;
            /* slate-700 */
        }

        .nav-scrolled .nav-search-btn:hover {
            background: #0f172a !important;
            color: #ffffff !important;
            border-color: #0f172a !important;
        }

        /* FIX TOMBOL MASUK */
        .nav-scrolled .btn-masuk {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }

        .nav-scrolled .btn-masuk:hover {
            background: #0f172a !important;
            color: #ffffff !important;
            border-color: #0f172a !important;
        }

        /* FIX TOMBOL DASHBOARD (AUTH STATE) */
        .nav-scrolled .btn-dashboard {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }

        .nav-scrolled .btn-dashboard:hover {
            background: #0f172a !important;
            color: #ffffff !important;
            border-color: #0f172a !important;
        }
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col relative">

    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">

        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <nav id="navbar"
        class="w-full fixed top-0 left-0 z-50 h-14 md:h-16 bg-transparent border-b border-transparent transition-all duration-300 flex items-center">
        <div class="w-full max-w-7xl mx-auto px-4 md:px-12 flex items-center justify-between">

            <a href="{{ route('home') }}"
                class="text-base md:text-xl font-extrabold tracking-tight text-white flex items-center gap-1.5 md:gap-2 transition-colors duration-300 nav-text">

                <!-- Gambar Logo -->
                <div
                    class="w-7 h-7 md:w-8 md:h-8 rounded-lg overflow-hidden shadow-xs border border-white/30 bg-white shrink-0">
                    <img src="{{ asset('storage/logos/logo.jpeg') }}" alt="Logo Easily Travel Fly"
                        class="w-full h-full object-cover">
                </div>

                <!-- Teks Logo (Tetap 1 warna) -->
                <span>Easily Travel Fly</span>
            </a>

            <div class="flex items-center gap-2 md:gap-3 text-xs md:text-sm font-semibold">

                <a href="{{ route('home') }}"
                    class="inline-flex items-center gap-1.5 bg-white/10 text-white border border-white/20 px-3 py-1.5 md:px-4 md:py-2 rounded-full backdrop-blur-md hover:bg-white hover:text-black hover:border-white transition-all duration-300 shadow-xs nav-search-btn">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-red-500"></i>
                    <span class="hidden sm:inline">Ubah Pencarian</span>
                </a>

                @auth
                    <a href="{{ route('dashboard') }}"
                        class="btn-dashboard bg-white/30 text-white border border-white/40 px-4 py-2 md:px-5 md:py-2.5 rounded-full backdrop-blur-md hover:bg-white hover:text-black transition-all duration-300 flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 md:w-4 md:h-4"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="btn-masuk hidden md:block bg-white/20 text-white border border-white/30 px-5 py-2 rounded-full backdrop-blur-md hover:bg-white hover:text-slate-950 hover:border-white transition-all duration-300 shadow-xs">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-white text-slate-950 px-4 py-2 text-[11px] md:text-sm md:px-6 md:py-2 rounded-full shadow-md hover:text-white hover:bg-red-600 transition-all duration-300 flex items-center gap-1 md:gap-1.5">
                        <span>Daftar</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 md:w-3.5 md:h-3.5"></i>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="relative z-10 flex-grow flex flex-col pt-16 md:pt-20 px-4 md:px-6 max-w-5xl w-full mx-auto mb-16 gap-6">

        <header
            class="bg-white border border-slate-200 rounded-2xl p-5 md:p-6 shadow-md mt-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold text-slate-400 uppercase tracking-wider">
                    <span class="flex items-center gap-1.5 text-slate-600"><i data-lucide="map-pin"
                            class="w-3.5 h-3.5 text-red-500"></i> {{ $departureAirport->city_name }}
                        ({{ $departureAirport->iata_code }})</span>
                    <i data-lucide="move-right" class="w-4 h-4 text-slate-300"></i>
                    <span class="flex items-center gap-1.5 text-slate-600"><i data-lucide="navigation"
                            class="w-3.5 h-3.5 text-red-500"></i> {{ $arrivalAirport->city_name }}
                        ({{ $arrivalAirport->iata_code }})</span>
                </div>
                <h1 class="text-xl md:text-2xl font-extrabold tracking-tight mt-1.5 text-slate-950">
                    {{ \Carbon\Carbon::parse($departureDate)->translatedFormat('l, d F Y') }}
                </h1>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-[10px] md:text-xs font-bold">
                <span
                    class="bg-slate-50 border border-slate-200 text-slate-600 px-3.5 py-1.5 rounded-full flex items-center gap-1.5">
                    <i data-lucide="users" class="w-3.5 h-3.5 text-slate-400"></i>
                    {{ $adults + $children + $infants }} Penumpang ({{ $flightClass }})
                </span>
                <span
                    class="{{ isset($isReturnFlight) && $isReturnFlight ? 'bg-blue-500 shadow-blue-500/10' : 'bg-red-500 shadow-red-500/10' }} text-white px-4 py-2 rounded-full uppercase tracking-wider shadow-xs">
                    {{ (isset($isReturnFlight) && $isReturnFlight) ? 'MEMILIH KEPULANGAN' : ($tripType == 'round_trip' ? 'MEMILIH KEBERANGKATAN' : 'SEKALI JALAN') }}
                </span>
            </div>
        </header>

        <main class="flex flex-col gap-6">

            <section class="w-full bg-white border border-slate-100 rounded-2xl p-4 md:p-5 shadow-xs">
                <div class="flex items-center gap-2 mb-3.5 pb-2 border-b border-slate-50">
                    <i data-lucide="calendar-days"
                        class="w-4 h-4 {{ isset($isReturnFlight) && $isReturnFlight ? 'text-blue-500' : 'text-red-500' }}"></i>
                    <h2 class="text-xs font-extrabold text-slate-900 tracking-tight uppercase">
                        Pilih Tanggal {{ (isset($isReturnFlight) && $isReturnFlight) ? 'Kepulangan' : 'Keberangkatan' }}
                    </h2>
                </div>

                <div class="relative group">
                    <div
                        class="flex md:hidden items-center justify-between text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-2 px-1 animate-pulse">
                        <span class="flex items-center gap-1">
                            <i data-lucide="arrow-left-right" class="w-3 h-3 text-red-500"></i> Geser untuk tanggal lain
                        </span>
                    </div>

                    <div
                        class="flex items-center gap-2.5 overflow-x-auto pb-2 scrollbar-none snap-x md:grid md:grid-cols-7 md:gap-3">
                        @foreach($dateTabs as $tab)
                                                <a href="{{ request()->fullUrlWithQuery([
                                'departure_date' => $tab['date_string'],
                                'date' => $tab['date_string'],
                                'return_date' => (isset($isReturnFlight) && $isReturnFlight) ? $tab['date_string'] : request('return_date')
                            ]) }}"
                                                    class="flex flex-col items-center justify-center min-w-[72px] sm:min-w-[85px] md:min-w-0 w-full py-3 rounded-xl border transition-all duration-150 snap-start active:scale-95 cursor-pointer
                                                                                                                                {{ $tab['is_active'] ? 'bg-slate-950 text-white border-slate-950 font-bold shadow-xs' : 'bg-slate-50 border-slate-200/60 text-slate-600 hover:bg-white hover:border-slate-900' }}">
                                                    <span
                                                        class="text-[9px] uppercase tracking-wider opacity-70 font-bold">{{ $tab['day_name'] }}</span>
                                                    <span class="text-base font-extrabold tracking-tight mt-0.5">{{ $tab['day_number'] }}</span>
                                                </a>
                        @endforeach
                    </div>
                </div>
            </section>

            @if($flights->isEmpty())
                <div class="text-center py-16 bg-white border border-slate-100 rounded-2xl px-6 shadow-xs">
                    <div
                        class="w-12 h-12 bg-red-50 rounded-xl border border-red-100/60 flex items-center justify-center mx-auto mb-4 text-red-500">
                        <i data-lucide="plane" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 tracking-tight">Tidak Ada Jadwal Penerbangan</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1 font-medium leading-relaxed">
                        Maaf, katalog armada untuk tanggal ini belum tersedia. Silakan pilih tanggal lain di slider
                        atas atau cek rekomendasi katalog di bawah.
                    </p>
                    <a href="{{ route('home') }}"
                        class="inline-flex items-center gap-1.5 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 text-xs font-bold px-5 py-2.5 rounded-xl mt-5 transition active:scale-95 cursor-pointer">
                        <i data-lucide="home" class="w-3.5 h-3.5"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            @else
                <div class="flex flex-col gap-4">
                    @foreach($flights as $flight)
                        <div
                            class="bg-white border border-slate-100 hover:border-slate-200 rounded-2xl shadow-xs flex flex-col transition duration-200 overflow-hidden">

                            <div class="p-5 md:p-6 flex flex-col md:flex-row md:items-center justify-between gap-6">

                                <div class="flex items-center gap-4 min-w-[220px]">
                                    @if($flight->airline->logo_path)
                                        <img src="{{ asset('storage/' . $flight->airline->logo_path) }}"
                                            alt="Logo {{ $flight->airline->name }}"
                                            class="w-12 h-12 object-contain border border-slate-100 rounded-xl p-1 bg-white">
                                    @else
                                        <div
                                            class="w-12 h-12 bg-slate-50 border border-slate-200 rounded-xl flex items-center justify-center text-[9px] font-bold text-slate-400 uppercase tracking-widest font-mono">
                                            {{ $flight->airline->iata_code }}
                                        </div>
                                    @endif
                                    <div>
                                        <h4
                                            class="font-bold text-base text-slate-900 group-hover:text-red-500 transition-colors">
                                            {{ $flight->airline->name }}
                                        </h4>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span
                                                class="text-xs text-slate-400 font-semibold font-mono tracking-wide">{{ $flight->flight_number }}</span>
                                            <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                            <span
                                                class="text-red-500 font-bold bg-red-50 px-1.5 py-0.5 rounded text-[9px] uppercase tracking-wide">
                                                {{ $flight->class }}
                                            </span>
                                            <span
                                                class="{{ $tripType === 'round_trip' ? 'text-blue-600 bg-blue-50' : 'text-slate-500 bg-slate-100' }} font-bold px-1.5 py-0.5 rounded text-[9px] uppercase tracking-wide">
                                                {{ $tripType === 'round_trip' ? 'Pergi Pulang' : 'One Way' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 md:gap-8 flex-1 justify-between md:justify-start px-2">
                                    <div class="text-left">
                                        <span
                                            class="block font-bold text-lg text-slate-950 font-mono tracking-tight">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</span>
                                        <span
                                            class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ $departureAirport->iata_code }}</span>
                                    </div>

                                    <div class="flex flex-col items-center flex-1 max-w-[140px]">
                                        <span
                                            class="text-[9px] text-slate-400 font-bold tracking-widest uppercase">Langsung</span>
                                        <div class="w-full h-[2px] bg-slate-100 my-1.5 relative">
                                            <div
                                                class="w-2 h-2 bg-red-500 border-2 border-white rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 shadow-xs">
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-2 text-[10px] text-slate-400 font-medium">
                                            <span class="flex items-center gap-0.5"><i data-lucide="luggage"
                                                    class="w-3 h-3 text-slate-300"></i>{{ $flight->luggage_capacity }}kg</span>
                                            <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                            <span class="text-amber-600 font-bold">Sisa {{ $flight->available_seats }}
                                                Kursi</span>
                                        </div>
                                        <span class="font-mono">
                                            {{ $flight->estimated_duration['short'] }}
                                        </span>
                                    </div>

                                    <div class="text-right">
                                        <span
                                            class="block font-bold text-lg text-slate-950 font-mono tracking-tight">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</span>
                                        <span
                                            class="text-xs text-slate-400 font-bold uppercase tracking-wider">{{ $arrivalAirport->iata_code }}</span>
                                    </div>
                                </div>

                                <div
                                    class="flex items-center md:flex-col justify-between md:justify-center md:items-end gap-3 border-t md:border-t-0 border-slate-100 pt-4 md:pt-0">
                                    <div class="md:text-right">
                                        <span class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider">
                                            Harga per org
                                            {{ (isset($isReturnFlight) && $isReturnFlight) ? '(Pulang)' : '(Pergi)' }}
                                        </span>
                                        <span class="text-lg font-extrabold text-slate-950 font-mono tracking-tight">
                                            IDR {{ number_format($flight->price, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button onclick="toggleFlightDetail('detail-{{ $flight->id }}', this)"
                                            class="bg-slate-50 border border-slate-200 hover:border-slate-400 text-slate-700 p-2 rounded-xl transition active:scale-95 cursor-pointer">
                                            <i data-lucide="chevron-down"
                                                class="w-4 h-4 transition-transform duration-200 btn-icon"></i>
                                        </button>

                                        {{-- KONDISI 1: TAHAP 1 (MEMILIH RUTE 1 UNTUK PP ATAU MULTI KOTA) --}}
                                        @if(in_array($tripType, ['round_trip', 'multi_city']) && (!isset($isReturnFlight) || !$isReturnFlight))
                                                                <a href="{{ route('flights.search', array_merge(request()->query(), [
                                                // Jika Multi Kota, ambil dari input leg2. Jika PP, tukar otomatis rute asal & tujuannya
                                                'departure_airport_id' => $tripType === 'multi_city' ? request('leg2_departure_id') : $arrivalAirport->id,
                                                'arrival_airport_id' => $tripType === 'multi_city' ? request('leg2_arrival_id') : $departureAirport->id,
                                                'departure_date' => $tripType === 'multi_city' ? request('leg2_date') : $returnDate,
                                                'outbound_id' => $flight->id,
                                                'date' => $tripType === 'multi_city' ? request('leg2_date') : $returnDate
                                            ])) }}" class="bg-slate-950 hover:bg-blue-600 border border-slate-950 hover:border-blue-600 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-all duration-200 shadow-xs flex items-center gap-1 active:scale-95 cursor-pointer">
                                                                    <span>{{ $tripType === 'multi_city' ? 'Pilih Rute 1' : 'Pilih Pergi' }}</span>
                                                                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                                                </a>

                                                                {{-- KONDISI 2: TAHAP 2 (ONE WAY, ATAU SELESAI MEMILIH RUTE 2) --}}
                                        @else
                                            @php
                                                $isReturn = isset($isReturnFlight) && $isReturnFlight;
                                                $detailRouteId = $isReturn ? $outboundId : $flight->id;
                                                $detailParams = array_merge(request()->query(), [
                                                    'return_flight_id' => $isReturn ? $flight->id : null
                                                ]);
                                            @endphp
                                            <a href="{{ route('flights.show', $detailRouteId) . '?' . http_build_query($detailParams) }}"
                                                class="bg-slate-950 hover:bg-red-500 border border-slate-950 hover:border-red-500 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition-all duration-200 shadow-xs flex items-center gap-1 active:scale-95 cursor-pointer">
                                                <span>{{ $isReturn ? ($tripType === 'multi_city' ? 'Pilih Rute 2' : 'Pilih Pulang') : 'Pilih' }}</span>
                                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div id="detail-{{ $flight->id }}"
                                class="hidden border-t border-slate-100 bg-slate-50/50 px-6 py-5 transition-all">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-xs">
                                    <div class="flex flex-col gap-2">
                                        <span
                                            class="font-extrabold text-slate-900 uppercase tracking-wider text-[10px] text-slate-400">Keberangkatan
                                            (Pergi)</span>
                                        <div class="font-bold text-slate-800 text-sm font-mono">
                                            {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                                        </div>
                                        <div class="font-medium text-slate-500 leading-relaxed">
                                            {{ $flight->departureAirport->name }}<br>
                                            <span class="font-bold text-slate-700">{{ $flight->departureAirport->city_name }}
                                                ({{ $flight->departureAirport->iata_code }})</span>
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col gap-2.5 border-t md:border-t-0 md:border-x border-slate-200/60 md:px-6 py-4 md:py-0">
                                        <span
                                            class="font-extrabold uppercase tracking-wider text-[10px] text-slate-400">Informasi
                                            Armada</span>

                                        <div class="font-bold text-slate-800 flex items-center gap-2">
                                            <i data-lucide="plane" class="w-4 h-4 text-red-500"></i>
                                            <span>{{ $flight->airplane_name ?? 'Boeing 737-800 NG' }}</span>
                                        </div>

                                        <div class="font-medium text-slate-500 space-y-1.5 mt-1">
                                            <p class="flex items-center gap-1.5">Maskapai: <span
                                                    class="font-bold text-slate-700">{{ $flight->airline->name }}</span></p>
                                            <p class="flex items-center gap-1.5">Nomor Seri: <span
                                                    class="font-mono font-bold text-slate-700">{{ $flight->flight_number }}</span>
                                            </p>

                                            <p class="flex items-center gap-1.5 text-slate-700 font-semibold">
                                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-400"></i>
                                                <span>Durasi Est: <span
                                                        class="font-bold text-slate-900">{{ $flight->estimated_duration['long'] }}</span></span>
                                            </p>

                                            <p class="flex items-center gap-1.5">
                                                <i data-lucide="luggage" class="w-3.5 h-3.5 text-emerald-500"></i>
                                                <span>Fasilitas: <span class="font-bold text-emerald-600">Bagasi
                                                        {{ $flight->luggage_capacity ?? '15' }}kg Gratis</span></span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex flex-col gap-2">
                                        <span
                                            class="font-extrabold text-slate-900 uppercase tracking-wider text-[10px] text-slate-400">Kedatangan
                                            (Tiba)</span>
                                        <div class="font-bold text-slate-800 text-sm font-mono">
                                            {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                                        </div>
                                        <div class="font-medium text-slate-500 leading-relaxed">
                                            {{ $flight->arrivalAirport->name }}<br>
                                            <span class="font-bold text-slate-700">{{ $flight->arrivalAirport->city_name }}
                                                ({{ $flight->arrivalAirport->iata_code }})</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>
            @endif

            <section class="w-full bg-white border border-slate-100 rounded-2xl p-5 md:p-6 shadow-xs">
                <div
                    class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-50">
                    <div>
                        <h2
                            class="text-xs font-extrabold text-slate-900 tracking-tight flex items-center gap-2 uppercase">
                            <i data-lucide="compass" class="w-4 h-4 text-red-500"></i>
                            {{ $catalogTitle }}
                        </h2>
                        <p class="text-[11px] text-slate-400 font-medium mt-0.5">Rekomendasi penerbangan aktif dari
                            pangkalan kota lain terdaftar nyata di sistem database.</p>
                    </div>
                    <span
                        class="text-[9px] font-bold text-slate-400 bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full uppercase tracking-wider self-start sm:self-auto">
                        {{ count($catalogFlights) }} Rute Terjadwal
                    </span>
                </div>

                <div class="flex flex-col gap-3.5">
                    @forelse($catalogFlights as $cFlight)
                                        <div
                                            class="bg-slate-50/60 border border-slate-200/50 hover:border-red-500/40 rounded-xl p-4 md:p-5 transition-all duration-200 flex flex-col md:flex-row md:items-center justify-between gap-4 group hover:bg-white hover:shadow-xs">

                                            <div class="flex items-center gap-3.5 min-w-[200px]">
                                                @if($cFlight->airline->logo_path)
                                                    <img src="{{ asset('storage/' . $cFlight->airline->logo_path) }}" alt="Logo"
                                                        class="w-10 h-10 object-contain border border-slate-100 rounded-lg p-1 bg-white">
                                                @else
                                                    <div
                                                        class="w-10 h-10 bg-white border border-slate-200 rounded-lg flex items-center justify-center text-[9px] font-bold text-slate-400 uppercase tracking-wider font-mono">
                                                        {{ $cFlight->airline->iata_code ?? 'GA' }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <h4 class="font-bold text-sm text-slate-900 group-hover:text-red-500 transition-colors">
                                                        {{ $cFlight->airline->name }}
                                                    </h4>
                                                    <p class="text-[11px] text-slate-400 font-medium mt-0.5 flex items-center gap-1.5">
                                                        <span
                                                            class="font-mono tracking-wider">{{ $cFlight->airline->iata_code ?? 'GA' }}-{{ $cFlight->id }}</span>
                                                        <span class="w-1 h-1 rounded-full bg-slate-300"></span>
                                                        <span
                                                            class="text-red-500 font-bold bg-red-50 px-1.5 py-0.5 rounded text-[9px] uppercase">{{ $cFlight->class }}</span>
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between md:justify-start gap-4 md:gap-10 flex-grow px-1">
                                                <div class="text-left">
                                                    <span
                                                        class="block font-extrabold text-sm md:text-base text-slate-950 font-mono tracking-tight">
                                                        {{ \Carbon\Carbon::parse($cFlight->departure_time)->format('H:i') }}
                                                    </span>
                                                    <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">
                                                        {{ $cFlight->departureAirport->city_name }}
                                                        ({{ $cFlight->departureAirport->iata_code }})
                                                    </span>
                                                </div>

                                                <div class="flex flex-col items-center flex-grow max-w-[100px] md:max-w-[120px]">
                                                    <span
                                                        class="text-[8px] text-slate-400 font-bold tracking-widest uppercase">Langsung</span>
                                                    <div class="w-full h-[1.5px] bg-slate-200/80 my-1 relative">
                                                        <div
                                                            class="w-1.5 h-1.5 bg-slate-400 border border-white rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                                        </div>
                                                    </div>
                                                    <span class="text-[10px] text-slate-400 font-semibold tracking-wide">
                                                        {{ \Carbon\Carbon::parse($cFlight->departure_time)->translatedFormat('d M') }}
                                                    </span>
                                                </div>

                                                <div class="text-right">
                                                    <span
                                                        class="block font-extrabold text-sm md:text-base text-slate-950 font-mono tracking-tight">
                                                        {{ \Carbon\Carbon::parse($cFlight->arrival_time)->format('H:i') }}
                                                    </span>
                                                    <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">
                                                        {{ $cFlight->arrivalAirport->city_name }}
                                                        ({{ $cFlight->arrivalAirport->iata_code }})
                                                    </span>
                                                </div>
                                            </div>

                                            <div
                                                class="flex items-center justify-between md:justify-end gap-4 border-t md:border-t-0 border-slate-200/50 pt-3 md:pt-0">
                                                <div class="md:text-right">
                                                    <span class="text-[9px] font-bold text-slate-400 block uppercase tracking-wider">
                                                        Mulai Dari / org
                                                        {{ (isset($isReturnFlight) && $isReturnFlight) ? '(Pulang)' : '(Pergi)' }}
                                                    </span>
                                                    <span
                                                        class="text-sm md:text-base font-extrabold text-slate-950 font-mono tracking-tight">
                                                        IDR {{ number_format($cFlight->price, 0, ',', '.') }}
                                                    </span>
                                                </div>
                                                <a href="{{ route('flights.search', array_merge(request()->query(), [
                            'departure_airport_id' => $cFlight->departure_airport_id,
                            'arrival_airport_id' => $cFlight->arrival_airport_id,
                            'departure_date' => \Carbon\Carbon::parse($cFlight->departure_time)->format('Y-m-d'),
                            'date' => \Carbon\Carbon::parse($cFlight->departure_time)->format('Y-m-d'),
                            'return_date' => (isset($isReturnFlight) && $isReturnFlight) ? \Carbon\Carbon::parse($cFlight->departure_time)->format('Y-m-d') : request('return_date'),
                            'flight_class' => $cFlight->class,
                            'trip_type' => request()->input('trip_type', 'one_way')
                        ])) }}"
                                                    class="bg-white hover:bg-slate-950 border border-slate-200 hover:border-slate-950 text-slate-800 hover:text-white text-xs font-bold px-4 py-2 rounded-xl transition-all duration-200 shadow-2xs flex items-center gap-0.5 active:scale-95 cursor-pointer">
                                                    <span>Lihat</span>
                                                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                                                </a>
                                            </div>

                                        </div>
                    @empty
                        <div
                            class="text-center py-10 bg-slate-50 border border-dashed border-slate-200 rounded-xl text-slate-400 text-xs font-semibold">
                            Belum ada rute alternatif terdaftar di sistem.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs flex items-start gap-4">
                    <div
                        class="w-9 h-9 bg-red-50 text-red-500 border border-red-100 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="shield-check" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Proteksi Penuh Tiket
                        </h3>
                        <p class="text-[11px] text-slate-400 leading-relaxed font-medium mt-1">Asuransi kompensasi penuh
                            jika terjadi kendala rute dari maskapai resmi.</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs flex items-start gap-4">
                    <div
                        class="w-9 h-9 bg-slate-50 text-slate-700 border border-slate-200 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="luggage" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Upgrade Kuota Bagasi
                        </h3>
                        <p class="text-[11px] text-slate-400 leading-relaxed font-medium mt-1">Bebas tambah kuota
                            kapasitas bagasi muatan terdaftar hingga 20kg langsung.</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs flex items-start gap-4">
                    <div
                        class="w-9 h-9 bg-slate-50 text-slate-700 border border-slate-200 rounded-xl flex items-center justify-center flex-shrink-0">
                        <i data-lucide="zap" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-extrabold text-slate-900 uppercase tracking-wider">Validasi Realtime
                        </h3>
                        <p class="text-[11px] text-slate-400 leading-relaxed font-medium mt-1">E-Ticket resmi langsung
                            diproses sinkron otomatis setelah pembayaran selesai.</p>
                    </div>
                </div>
            </section>

            <section class="w-full bg-white border border-slate-100 rounded-2xl p-5 shadow-xs">
                <div class="mb-4 pb-2 border-b border-slate-50">
                    <h2 class="text-xs font-extrabold text-slate-900 tracking-tight flex items-center gap-2 uppercase">
                        <i data-lucide="help-circle" class="w-4 h-4 text-slate-400"></i> Pertanyaan Umum (FAQ) Pembelian
                        Tiket
                    </h2>
                </div>

                <div class="flex flex-col gap-3 font-medium text-xs text-slate-500">
                    <div class="p-3.5 bg-slate-50 border border-slate-100/30 rounded-xl flex flex-col gap-1">
                        <span class="font-extrabold text-slate-950 text-xs">Bagaimana cara kerja pembelian tiket
                            di Easily Travel Fly?</span>
                        <p class="text-[11px] text-slate-400 leading-relaxed mt-0.5">Sistem kami akan mencarikan jadwal
                            maskapai penerbangan terbaik, mengamankan data manifes KTP/Paspor Anda, dan menerbitkan
                            e-ticket PDF resmi.</p>
                    </div>
                    <div class="p-3.5 bg-slate-50 border border-slate-100/30 rounded-xl flex flex-col gap-1">
                        <span class="font-extrabold text-slate-950 text-xs">Apakah metode pembayaran aman dan
                            diverifikasi otomatis?</span>
                        <p class="text-[11px] text-slate-400 leading-relaxed mt-0.5">Ya, kami terintegrasi resmi dengan
                            Payment Gateway Midtrans. Anda bisa membayar aman menggunakan Virtual Account atau
                            QRIS dengan verifikasi otomatis secara realtime.</p>
                    </div>
                </div>
            </section>

        </main>
    </div>

    <script>
        lucide.createIcons();

        // LOGIKA TRANSISI DETEKSI SCROLL WINDOW
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 40) {
                navbar.classList.add('nav-scrolled');
            } else {
                navbar.classList.remove('nav-scrolled');
            }
        });


        function toggleFlightDetail(id, btnElement) {
            const detailBlock = document.getElementById(id);
            const icon = btnElement.querySelector('.btn-icon');

            if (detailBlock.classList.contains('hidden')) {
                detailBlock.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
            } else {
                detailBlock.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
            }
        }
    </script>
</body>

</html>