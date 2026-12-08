<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Meta Deskripsi Standar (Untuk SEO Google) -->
    <meta name="description"
        content="Platform pemesanan tiket pesawat resmi & terpercaya. Nikmati penawaran harga terbaik dengan proteksi penuh, transparansi, dan transaksi aman tanpa biaya tersembunyi.">

    <!-- Open Graph / WhatsApp / Facebook (Ini yang memunculkan preview saat share link) -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="Easily Travel Fly — Tiket Pesawat Resmi & Terpercaya">
    <meta property="og:description"
        content="Platform pemesanan tiket pesawat resmi & terpercaya. Nikmati penawaran harga terbaik dengan proteksi penuh, transparansi, dan transaksi aman tanpa biaya tersembunyi.">
    <!-- Ganti 'images/banner-share.jpg' dengan lokasi gambar logomu di folder public -->
    <meta property="og:image" content="{{ asset('storage/logos/logo.jpeg') }}">

    <!-- Twitter Card (Opsional, tapi bagus jika link disebar di X/Twitter) -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Easily Travel Fly — Tiket Pesawat Premium">
    <meta name="twitter:description"
        content="Platform pemesanan tiket pesawat premium terpercaya. Nikmati penawaran harga terbaik dengan proteksi penuh, transparansi, dan transaksi aman tanpa biaya tersembunyi.">
    <meta name="twitter:image" content="{{ asset('storage/logos/logo.jpeg') }}">
    @vite('resources/css/app.css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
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

        /* Base Glassmorphism Smooth Theme */
        .glass-panel {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* State ketika navbar di-scroll (Gaya Memutih Solid) */
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.05);
        }

        /* PERBAIKAN WARNA TEKS LOGO & UTAMA */
        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
            /* slate-900 */
        }

        .nav-scrolled .nav-icon {
            color: #ef4444 !important;
            /* red-500 */
        }

        /* PERBAIKAN TOMBOL SEBELUM LOGIN */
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

        /* PERBAIKAN TOMBOL SETELAH LOGIN (AUTH STATE) */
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

        select {
            background-image: none !important;
        }

        /* Mengunci scroll dasar pada dokumen utama agar video tetap fixed background */
        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow-y: hidden;
            overscroll-behavior: none;
            scroll-behavior: smooth;
        }

        /* #scroll-container {
            overscroll-behavior: contain;
            scrollbar-width: thin;
        } */
    </style>
</head>

<body class="bg-slate-900 text-slate-900 antialiased relative">

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none flex items-center justify-center bg-slate-900">
        <video autoplay loop muted playsinline preload="auto"
            class="absolute w-[100vh] h-[100vw] max-w-none object-cover rotate-280 transform origin-center scale-150 md:scale-110">
            <source src="{{ asset('videos/vid.mp4') }}" type="video/mp4">
            Your browser does not support the video tag.
        </video>
        <div class="absolute inset-0 bg-black/40 backdrop-brightness-95"></div>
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
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="btn-dashboard bg-white/30 text-white border border-white/40 px-4 py-2 md:px-5 md:py-2.5 rounded-full backdrop-blur-md hover:bg-white hover:text-black transition-all duration-300 flex items-center gap-1.5 shadow-xs">
                        <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 md:w-4 md:h-4"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="btn-masuk hidden md:block bg-white/20 text-white border border-white/30 px-5 py-2.5 rounded-full backdrop-blur-md hover:bg-white hover:text-slate-950 hover:border-white transition-all duration-300 shadow-xs">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                        class="bg-white text-slate-950 px-4 py-2 text-[11px] md:text-sm md:px-6 md:py-2.5 rounded-full shadow-md hover:text-white hover:bg-red-600 transition-all duration-300 flex items-center gap-1 md:gap-1.5">
                        <span>Daftar</span>
                        <i data-lucide="arrow-right" class="w-3 h-3 md:w-3.5 md:h-3.5"></i>
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- KOTAK PENGINTAI ERROR VALIDASI LARAVEL -->
    @if ($errors->any())
        <div class="max-w-7xl mx-auto px-4 mt-24 mb-4 relative z-50">
            <div class="bg-red-500/90 border border-red-300 text-white px-6 py-4 rounded-2xl shadow-xl backdrop-blur-md">
                <div class="flex items-center gap-2 font-bold mb-2 text-sm">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                    <span>Pencarian Gagal! Laravel menolak data berikut:</span>
                </div>
                <ul class="list-disc list-inside text-xs space-y-1 font-mono">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <div id="scroll-container" class="relative z-10 w-full h-screen overflow-y-auto">

        <!-- Wrapper Hero -->
        <div class="w-full h-screen flex flex-col justify-center items-center px-4 md:px-6 relative z-10">
            <header class="max-w-4xl mx-auto text-center">

                <!-- Tag Label -->
                <div class="flex items-center gap-2.5 md:gap-3.5 text-center justify-center mb-6 md:mb-8 w-fit mx-auto">

                    <!-- Garis Samping Kiri (Pendek, Sedikit Lebih Tebal, Merah Gradien) -->
                    <div class="w-8 md:w-12 h-[1.5px] bg-gradient-to-r from-red-600/0 via-red-600/70 to-red-600/0">
                    </div>

                    <!-- Teks Tengah (Ukuran Kecil, Warna Merah, Huruf Besar) -->
                    <h3
                        class="text-red-600 tracking-[0.22em] text-[10px] md:text-xs font-semibold uppercase whitespace-nowrap">
                        Premium Flight Booking
                    </h3>

                    <!-- Garis Samping Kanan (Pendek, Sedikit Lebih Tebal, Merah Gradien) -->
                    <div class="w-8 md:w-12 h-[1.5px] bg-gradient-to-l from-red-600/0 via-red-600/70 to-red-600/0">
                    </div>
                </div>

                <!-- Heading: Dikecilkan untuk mobile agar tidak menumpuk -->
                <h1
                    class="text-xl sm:text-4xl md:text-6xl lg:text-7xl font-bold tracking-tight text-white mb-4 md:mb-6 leading-tight whitespace-nowrap">
                    Jelajahi Dunia Bersama Kami
                </h1>

                <!-- Paragraph: Ukuran font disesuaikan -->
                <p
                    class="text-sm md:text-lg text-white/70 max-w-xl sm:max-w-sm md:max-w-2xl mx-auto font-normal mb-8 md:mb-10 px-2">
                    Dari liburan keluarga hingga perjalanan bisnis, kami siap membantu Anda dengan layanan profesional,
                    harga terbaik, dan proses pemesanan yang mudah.
                </p>

                <!-- Buttons: Dibuat lebih ramping di mobile -->
                <div class="flex flex-wrap items-center justify-center gap-3 md:gap-4 mb-8 md:mb-12">
                    <a href="#section-form"
                        class="px-6 py-2.5 md:px-8 md:py-3 bg-red-600 hover:bg-red-700 text-white text-sm md:text-base font-bold rounded-full transition-all">
                        Pesan Sekarang
                    </a>
                    <a href="#section-destinasi"
                        class="px-6 py-2.5 md:px-8 md:py-3 bg-white/10 hover:bg-white/20 text-white text-sm md:text-base font-bold rounded-full backdrop-blur-md transition-all">
                        Lihat Destinasi
                    </a>
                </div>

                <!-- Stats: Gap dikurangi pada mobile agar tetap muat di layar -->
                <div class="flex justify-center gap-4 md:gap-16 text-white/80">
                    <div class="flex flex-col items-center">
                        <!-- Judul diperkecil dari text-lg ke text-sm di mobile -->
                        <span class="text-sm md:text-2xl font-bold text-white">Terpercaya</span>
                        <!-- Subtitle diperkecil dari 10px ke 9px di mobile -->
                        <span class="text-[9px] md:text-xs uppercase tracking-widest opacity-60">100% Aman</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-sm md:text-2xl font-bold text-white">2 Juta+</span>
                        <span class="text-[9px] md:text-xs uppercase tracking-widest opacity-60">Pengguna</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <span class="text-sm md:text-2xl font-bold text-white">500+</span>
                        <span class="text-[9px] md:text-xs uppercase tracking-widest opacity-60">Maskapai</span>
                    </div>
                </div>

            </header>
        </div>

        <main id="section-form" class="max-w-4xl w-full mx-auto px-4 md:px-6 flex items-center justify-center mb-10">
            <div
                class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-[1rem] p-7 shadow-2xl shadow-black/40 w-full relative">

                {{-- <div
                    class="absolute inset-0 bg-gradient-to-b from-white/5 to-transparent pointer-events-none rounded-[1rem]">
                </div> --}}

                <form action="{{ route('flights.search') }}" method="GET" id="flightForm"
                    class="flex flex-col gap-3 relative z-10">

                    <!-- TAB PILIHAN RUTE -->
                    <div class="flex items-center gap-2 relative z-[60]">
                        <label
                            class="flex items-center justify-center gap-2 cursor-pointer text-[11px] font-bold px-5 py-2 rounded-full transition-all duration-300 has-[:checked]:bg-red-600 has-[:checked]:text-white has-[:checked]:border-red-600 bg-transparent text-white/70 hover:text-white backdrop-blur-md">
                            <input type="radio" name="trip_type" value="one_way" checked class="hidden"
                                onchange="toggleReturnType()">
                            <span>Sekali Jalan</span>
                        </label>
                        <label
                            class="flex items-center justify-center gap-2 cursor-pointer text-[11px] font-bold px-5 py-2 rounded-full transition-all duration-300 has-[:checked]:bg-red-600 has-[:checked]:text-white has-[:checked]:border-red-600 bg-transparent text-white/70 hover:text-white backdrop-blur-md">
                            <input type="radio" name="trip_type" value="round_trip" class="hidden"
                                onchange="toggleReturnType()">
                            <span>Pulang Pergi</span>
                        </label>
                        <label
                            class="flex items-center justify-center gap-2 cursor-pointer text-[11px] font-bold px-5 py-2 rounded-full transition-all duration-300 has-[:checked]:bg-red-600 has-[:checked]:text-white has-[:checked]:border-red-600 bg-transparent text-white/70 hover:text-white backdrop-blur-md">
                            <input type="radio" name="trip_type" value="multi_city" class="hidden"
                                onchange="toggleReturnType()">
                            <span>Multi Kota</span>
                        </label>
                    </div>

                    <!-- KARTU RUTE 1 (KEBERANGKATAN) -->
                    <div
                        class="grid grid-cols-[1fr_auto_1fr] bg-white/5 rounded-2xl border border-white/10 backdrop-blur-sm relative items-center z-[50]">

                        <!-- DARI (DEPARTURE) -->
                        <div
                            class="flex flex-col justify-center p-4 bg-transparent hover:bg-white/5 rounded-2xl transition-all cursor-pointer group relative">
                            <input type="hidden" name="departure_airport_id" id="input_departure"
                                value="{{ optional($defaultDeparture)->id ?? 0 }}" required>

                            <div onclick="openDestinationModal('departure')"
                                class="w-full flex flex-col justify-center">
                                <label
                                    class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-1 select-none cursor-pointer">Dari</label>
                                <div class="flex flex-col">
                                    <span class="text-2xl md:text-3xl font-extrabold text-white tracking-tight truncate"
                                        id="iata_departure">{{ optional($defaultDeparture)->iata_code ?? '-' }}</span>
                                    <span class="text-xs md:text-sm font-bold text-white mt-0.5 truncate"
                                        id="city_departure">{{ optional($defaultDeparture)->city_name ?? '-' }}</span>
                                    <span class="text-xs text-white/50 font-medium line-clamp-1"
                                        id="name_departure">{{ optional($defaultDeparture)->airport_name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- TOMBOL SWAP RUTE 1 -->
                        <div class="flex justify-center items-center z-10 -my-3 md:-mx-3 md:my-0 relative">
                            <button type="button" onclick="swapDestinations()"
                                class="w-9 h-9 bg-black/40 border border-white/30 text-white rounded-full flex items-center justify-center hover:bg-white/10 hover:scale-105 transition-all duration-300 active:rotate-180 cursor-pointer backdrop-blur-md">
                                <i data-lucide="arrow-left-right" class="w-4 h-4 hidden md:block"></i>
                                <i data-lucide="arrow-up-down" class="w-4 h-4 md:hidden"></i>
                            </button>
                        </div>

                        <!-- KE (ARRIVAL) -->
                        <div
                            class="flex flex-col justify-center p-4 bg-transparent hover:bg-white/5 rounded-2xl transition-all cursor-pointer group relative">
                            <input type="hidden" name="arrival_airport_id" id="input_arrival"
                                value="{{ optional($defaultArrival)->id ?? 0 }}" required>

                            <div onclick="openDestinationModal('arrival')"
                                class="w-full flex flex-col justify-center items-end text-right">
                                <label
                                    class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-1 select-none cursor-pointer">Ke</label>
                                <div class="flex flex-col items-end">
                                    <span class="text-2xl md:text-3xl font-extrabold text-white tracking-tight"
                                        id="iata_arrival">{{ optional($defaultArrival)->iata_code ?? '-' }}</span>
                                    <span class="text-xs md:text-sm font-bold text-white mt-0.5"
                                        id="city_arrival">{{ optional($defaultArrival)->city_name ?? '-' }}</span>
                                    <span class="text-xs text-white/50 font-medium line-clamp-1 text-right"
                                        id="name_arrival">{{ optional($defaultArrival)->airport_name ?? '-' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- TANGGAL PERGI & PULANG (GRID 2 KOLOM YANG DIPERBAIKI) -->
                    <div class="grid grid-cols-2 gap-3 relative z-[40]">
                        <x-datepicker-modal type="departure" label="Pergi" />
                        <x-datepicker-modal type="return" label="Pulang" :disabled="true" />
                    </div>
                    <!-- PENTING: Penutup grid 2 kolom harus tepat di sini agar Rute 2 tidak bertumpuk -->

                    <!-- SECTION RUTE 2 (MULTI KOTA) -->
                    <div id="multiCityLeg2"
                        class="hidden flex-col gap-3 pt-4 border-t border-white/20 mt-1 relative z-[35]">
                        <div class="flex items-center justify-between px-1">
                            <span
                                class="text-[11px] font-bold text-amber-400 uppercase tracking-widest flex items-center gap-1.5">
                                <i data-lucide="plane-takeoff" class="w-3.5 h-3.5"></i> Penerbangan Kedua (Rute 2)
                            </span>
                            <span class="text-[10px] text-white/50 font-medium">Bisa pilih tanggal & kota berbeda</span>
                        </div>

                        <!-- KARTU DARI & KE RUTE 2 -->
                        <div
                            class="grid grid-cols-[1fr_auto_1fr] bg-white/5 rounded-2xl border border-white/10 backdrop-blur-sm relative items-center z-[30]">

                            <!-- DARI (RUTE 2) -->
                            <div
                                class="flex flex-col justify-center p-4 bg-transparent hover:bg-white/5 rounded-2xl transition-all cursor-pointer group relative">
                                <input type="hidden" name="leg2_departure_id" id="input_leg2_departure"
                                    value="{{ optional($defaultArrival)->id ?? 0 }}" disabled>

                                <div onclick="openDestinationModal('leg2_departure')"
                                    class="w-full flex flex-col justify-center">
                                    <label
                                        class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-1 select-none cursor-pointer">Dari
                                        (Rute 2)</label>
                                    <div class="flex flex-col">
                                        <span
                                            class="text-2xl md:text-3xl font-extrabold text-white tracking-tight truncate"
                                            id="iata_leg2_departure">{{ optional($defaultArrival)->iata_code ?? '-' }}</span>
                                        <span class="text-xs md:text-sm font-bold text-white mt-0.5 truncate"
                                            id="city_leg2_departure">{{ optional($defaultArrival)->city_name ?? '-' }}</span>
                                        <span class="text-xs text-white/50 font-medium line-clamp-1"
                                            id="name_leg2_departure">{{ optional($defaultArrival)->airport_name ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- TOMBOL SWAP RUTE 2 -->
                            <div class="flex justify-center items-center z-10 -my-3 md:-mx-3 md:my-0 relative">
                                <button type="button" onclick="swapLocations('leg2')"
                                    class="w-9 h-9 bg-black/40 border border-white/30 text-white rounded-full flex items-center justify-center hover:bg-white/10 hover:scale-105 transition-all duration-300 active:rotate-180 cursor-pointer backdrop-blur-md">
                                    <i data-lucide="arrow-left-right" class="w-4 h-4 hidden md:block"></i>
                                    <i data-lucide="arrow-up-down" class="w-4 h-4 md:hidden"></i>
                                </button>
                            </div>

                            <!-- KE (RUTE 2) -->
                            <div
                                class="flex flex-col justify-center p-4 bg-transparent hover:bg-white/5 rounded-2xl transition-all cursor-pointer group relative">
                                <input type="hidden" name="leg2_arrival_id" id="input_leg2_arrival"
                                    value="{{ optional($defaultDeparture)->id ?? 0 }}" disabled>

                                <div onclick="openDestinationModal('leg2_arrival')"
                                    class="w-full flex flex-col justify-center items-end text-right">
                                    <label
                                        class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-1 select-none cursor-pointer">Ke
                                        (Rute 2)</label>
                                    <div class="flex flex-col items-end">
                                        <span class="text-2xl md:text-3xl font-extrabold text-white tracking-tight"
                                            id="iata_leg2_arrival">{{ optional($defaultDeparture)->iata_code ?? '-' }}</span>
                                        <span class="text-xs md:text-sm font-bold text-white mt-0.5"
                                            id="city_leg2_arrival">{{ optional($defaultDeparture)->city_name ?? '-' }}</span>
                                        <span class="text-xs text-white/50 font-medium line-clamp-1 text-right"
                                            id="name_leg2_arrival">{{ optional($defaultDeparture)->airport_name ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TANGGAL RUTE 2 -->
                        <div class="w-full relative z-[25]">
                            <x-datepicker-modal type="leg2" label="Tanggal Rute 2" />
                        </div>
                    </div>

                    <!-- INPUT HIDDEN -->
                    <input type="hidden" name="adults" id="input_adults" value="1">
                    <input type="hidden" name="children" id="input_children" value="0">
                    <input type="hidden" name="infants" id="input_infants" value="0">
                    <input type="hidden" name="flight_class" id="input_class" value="Ekonomi">

                    <!-- PENUMPANG & KELAS -->
                    <div onclick="openPassengerModal()"
                        class="flex items-center px-4 py-3 bg-white/5 hover:bg-white/10 rounded-2xl border border-white/10 cursor-pointer transition-colors backdrop-blur-md z-[20] gap-3">
                        <i data-lucide="users" class="w-5 h-5 text-white/50 flex-shrink-0"></i>
                        <div class="w-full flex items-center justify-between">
                            <div class="flex flex-col w-full">
                                <label
                                    class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-0.5 cursor-pointer">
                                    Penumpang & Kelas
                                </label>
                                <span class="text-sm font-bold text-white" id="summary_passenger_class">
                                    1 Penumpang, Ekonomi
                                </span>
                            </div>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-white/50"></i>
                        </div>
                    </div>

                    <!-- KODE PROMO -->
                    <div
                        class="flex items-center px-4 py-3 bg-white/5 hover:bg-white/10 rounded-2xl border border-white/10 relative cursor-pointer transition-colors backdrop-blur-md z-[15] gap-3">
                        <i data-lucide="ticket-percent" class="w-5 h-5 text-white/50 flex-shrink-0"></i>
                        <div class="flex flex-col w-full">
                            <label
                                class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-0.5 cursor-pointer">Kode
                                Promo (Opsional)</label>
                            <input type="text" name="promo_code" placeholder="Masukan kode promo"
                                class="w-full bg-transparent text-sm font-bold text-white placeholder-white/70 outline-none">
                        </div>
                    </div>

                    <!-- TOMBOL CARI -->
                    <button type="submit"
                        class="w-full py-3 mt-1 bg-red-600 hover:bg-red-500 active:scale-[0.99] text-white font-bold text-base rounded-full transition-all duration-300 shadow-lg shadow-red-600/20 flex items-center justify-center gap-2 cursor-pointer relative z-[10]">
                        <span>Cari Penerbangan</span>
                    </button>

                </form>
            </div>
        </main>
        @include('frontend.components._promo')
        @include('frontend.components._popular_destinations')
        @include('frontend.components._airlines')
        @include('frontend.components._testimonials')
        @include('frontend.components._why_choose_us')
        @include('frontend.components._footer')
    </div>

    @vite('resources/js/custom-calendar.js')

    <x-destination-modal />

    @vite('resources/js/destination.js')

    <x-passenger-modal />

    @vite('resources/js/passenger.js')

    <script>
        // Menyimpan semua data bandara ke window agar bisa dibaca oleh file JS eksternal
        window.allAirports = @json($airports);

        // Inisialisasi icon Lucide
        lucide.createIcons();

        // ==========================================
        // CALLBACK KALENDER (KHUSUS TIKET PESAWAT)
        // ==========================================
        window.onDateSelected = function (type, selectedDate) {
            if (type === 'departure') {
                // Atur batas minimal tanggal untuk Pulang PP dan Rute 2 agar tidak sebelum tanggal Rute 1
                ['return', 'leg2'].forEach(targetType => {
                    if (!window.allCalStates[targetType]) {
                        window.allCalStates[targetType] = {
                            date: new Date(selectedDate),
                            selected: null,
                            minDate: new Date(selectedDate),
                            view: 'days'
                        };
                    }
                    window.allCalStates[targetType].minDate = new Date(selectedDate);
                    window.allCalStates[targetType].date = new Date(selectedDate);

                    // Jika tanggal yang sempat dipilih di Rute 2 / Pulang ternyata lebih lampau dari Rute 1, reset!
                    if (window.allCalStates[targetType].selected && window.allCalStates[targetType].selected < selectedDate) {
                        window.allCalStates[targetType].selected = null;
                        const display = document.getElementById(targetType + '_display');
                        if (display) {
                            display.innerText = 'Pilih tanggal';
                            display.classList.replace('text-white', 'text-white/70');
                            display.classList.replace('font-bold', 'font-normal');
                        }
                        const input = document.getElementById(targetType + '_date');
                        if (input) input.value = '';
                    }
                });
            }
        };

        // ==========================================
        // 2. LOGIKA RADIO BUTTON (SEKALI JALAN / PP / MULTI KOTA)
        // ==========================================
        function toggleReturnType() {
            const tripType = document.querySelector('input[name="trip_type"]:checked').value;

            // Elemen Pulang Pergi
            const returnTrigger = document.getElementById('return_trigger');
            const returnInput = document.getElementById('return_date');
            const returnDisplay = document.getElementById('return_display');

            // Elemen Multi Kota Rute 2
            const multiCityLeg2 = document.getElementById('multiCityLeg2');
            const leg2Inputs = multiCityLeg2 ? multiCityLeg2.querySelectorAll('input') : [];

            // 1. Jika Pilih PULANG PERGI
            if (tripType === 'round_trip') {
                if (returnTrigger) {
                    returnTrigger.classList.remove('opacity-50', 'cursor-not-allowed');
                    returnTrigger.classList.add('cursor-pointer', 'hover:bg-white/10');
                }
                if (returnInput) {
                    returnInput.removeAttribute('disabled');
                    returnInput.setAttribute('required', 'true');
                }

                if (multiCityLeg2) {
                    multiCityLeg2.classList.add('hidden');
                    multiCityLeg2.style.display = 'none';
                    leg2Inputs.forEach(input => {
                        input.setAttribute('disabled', 'true');
                        input.removeAttribute('required');
                    });
                }

                // 2. Jika Pilih MULTI KOTA
            } else if (tripType === 'multi_city') {
                if (returnTrigger) {
                    returnTrigger.classList.add('opacity-50', 'cursor-not-allowed');
                    returnTrigger.classList.remove('cursor-pointer', 'hover:bg-white/10');
                }
                if (returnInput) {
                    returnInput.setAttribute('disabled', 'true');
                    returnInput.removeAttribute('required');
                    returnInput.value = '';
                }
                if (returnDisplay) {
                    returnDisplay.innerText = 'Pilih tanggal';
                    returnDisplay.classList.replace('text-white', 'text-white/70');
                    returnDisplay.classList.replace('font-bold', 'font-normal');
                }
                if (window.allCalStates && window.allCalStates['return']) {
                    window.allCalStates['return'].selected = null;
                }

                // Munculkan Rute 2 & Aktifkan Input agar terkirim ke Server
                if (multiCityLeg2) {
                    multiCityLeg2.classList.remove('hidden');
                    multiCityLeg2.style.display = 'flex';
                    leg2Inputs.forEach(input => {
                        input.removeAttribute('disabled');
                        input.setAttribute('required', 'true');
                    });
                }

                // 3. Jika Pilih SEKALI JALAN (One Way)
            } else {
                if (returnTrigger) {
                    returnTrigger.classList.add('opacity-50', 'cursor-not-allowed');
                    returnTrigger.classList.remove('cursor-pointer', 'hover:bg-white/10');
                }
                if (returnInput) {
                    returnInput.setAttribute('disabled', 'true');
                    returnInput.removeAttribute('required');
                    returnInput.value = '';
                }
                if (returnDisplay) {
                    returnDisplay.innerText = 'Pilih tanggal';
                    returnDisplay.classList.replace('text-white', 'text-white/70');
                    returnDisplay.classList.replace('font-bold', 'font-normal');
                }
                if (window.allCalStates && window.allCalStates['return']) {
                    window.allCalStates['return'].selected = null;
                }

                if (multiCityLeg2) {
                    multiCityLeg2.classList.add('hidden');
                    multiCityLeg2.style.display = 'none';
                    leg2Inputs.forEach(input => {
                        input.setAttribute('disabled', 'true');
                        input.removeAttribute('required');
                    });
                }
            }
        }

        // ==========================================
        // 3. LOGIKA SWITCH LOKASI (Dukungan Rute 1 & Rute 2)
        // ==========================================
        function swapLocations(prefixType = '') {
            const depPrefix = prefixType ? `${prefixType}_departure` : 'departure';
            const arrPrefix = prefixType ? `${prefixType}_arrival` : 'arrival';

            const fields = ['input', 'iata', 'city', 'name'];
            fields.forEach(field => {
                const depElement = document.getElementById(`${field}_${depPrefix}`);
                const arrElement = document.getElementById(`${field}_${arrPrefix}`);

                if (depElement && arrElement) {
                    if (field === 'input') {
                        const temp = depElement.value;
                        depElement.value = arrElement.value;
                        arrElement.value = temp;
                    } else {
                        const temp = depElement.innerText;
                        depElement.innerText = arrElement.innerText;
                        arrElement.innerText = temp;
                    }
                }
            });
        }

        function selectLocation(type, id, iata, city, name) {
            document.getElementById('input_' + type).value = id;
            document.getElementById('iata_' + type).innerText = iata;
            document.getElementById('city_' + type).innerText = city;
            document.getElementById('name_' + type).innerText = name;
            document.querySelectorAll('.dropdown-menu').forEach(menu => {
                menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            });
        }

        // ==========================================
        // 4. PENUMPANG & KELAS
        // ==========================================
        let pax = { adults: 1, children: 0, infants: 0 };
        let flightClass = 'Ekonomi';

        function updatePassenger(type, change) {
            let newValue = pax[type] + change;
            if (type === 'adults' && newValue < 1) return;
            if (type === 'children' && newValue < 0) return;
            if (type === 'infants' && (newValue < 0 || newValue > pax.adults)) {
                alert('Jumlah bayi tidak boleh melebihi jumlah dewasa.');
                return;
            }
            pax[type] = newValue;
            document.getElementById('txt_' + type).innerText = newValue;
            document.getElementById('input_' + type).value = newValue;
            updatePassengerSummary();
        }

        function updateClass(val) {
            flightClass = val;
            document.getElementById('input_class').value = val;
            updatePassengerSummary();
        }

        function updatePassengerSummary() {
            const total = pax.adults + pax.children + pax.infants;
            document.getElementById('summary_passenger_class').innerText = `${total} Penumpang, ${flightClass}`;
        }

        // ==========================================
        // 5. GLOBAL DROPDOWN & NAVBAR SCROLL
        // ==========================================
        function toggleDropdown(element) {
            const parent = element.closest('.custom-dropdown');
            const menu = parent.querySelector('.dropdown-menu');
            document.querySelectorAll('.dropdown-menu').forEach(item => {
                if (item !== menu) item.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            });
            menu.classList.toggle('opacity-0');
            menu.classList.toggle('scale-95');
            menu.classList.toggle('pointer-events-none');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.custom-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                });
            }
        });

        const navbar = document.getElementById('navbar');
        const scrollContainer = document.querySelector('.overflow-y-auto');
        if (scrollContainer) {
            scrollContainer.addEventListener('scroll', () => {
                if (scrollContainer.scrollTop > 40) {
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.remove('nav-scrolled');
                }
            });
        }



        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault(); // Mencegah loncatan instan browser

                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                const container = document.getElementById('scroll-container');

                if (targetElement && container) {
                    // Menghitung posisi relatif target terhadap container
                    const targetPosition = targetElement.offsetTop - container.offsetTop;

                    // Menggunakan fungsi scroll native dengan opsi smooth
                    container.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
</body>

</html>