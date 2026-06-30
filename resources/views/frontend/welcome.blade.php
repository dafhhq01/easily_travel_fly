<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easily Travel — Jastip Tiket Pesawat Premium</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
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
            color: #0f172a !important; /* slate-900 */
        }

        .nav-scrolled .nav-icon {
            color: #ef4444 !important; /* red-500 */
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
            overflow: hidden;
        }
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
                <i data-lucide="plane-takeoff" class="w-4 h-4 md:w-5 md:h-5 text-red-500 transition-colors duration-300 nav-icon"></i>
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

    <div class="relative z-10 w-full h-screen overflow-y-auto">
        
        <div class="w-full min-h-screen flex flex-col justify-between pt-16 md:pt-20 pb-12 flex-shrink-0">
            
            <header class="max-w-4xl mx-auto text-center pt-6 md:pt-12 pb-4 px-6 flex-shrink-0">
                <h1 class="text-3xl md:text-6xl font-semibold tracking-tight text-white mb-3 md:mb-5 leading-tight">
                    Terbang Lebih Berkelas.<br class="hidden md:block"> Nikmati Harga Tiket Terbaik.
                </h1>
                <p class="text-sm md:text-lg text-white/80 max-w-xl mx-auto font-normal drop-shadow-xs">
                    Platform katalog tiket pesawat dengan penawaran harga terbaik, proteksi penuh, dan transparansi tanpa biaya tersembunyi.
                </p>
            </header>

            <main class="max-w-6xl w-full mx-auto px-6 py-4 flex items-center justify-center">
                <div class="glass-panel rounded-3xl p-5 md:p-8 shadow-2xl shadow-black/20 w-full">
                    <form action="{{ route('flights.search') }}" method="GET" id="flightForm">

                        <div class="flex flex-wrap items-center gap-4 mb-5">
                            <div class="flex items-center gap-1 bg-black/20 p-1 rounded-full border border-white/10">
                                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-white px-4 py-2 rounded-full has-[:checked]:bg-white has-[:checked]:text-slate-950 transition-all duration-300">
                                    <input type="radio" name="trip_type" value="one_way" checked class="hidden">
                                    <span>Satu Arah</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-white/80 px-4 py-2 rounded-full has-[:checked]:bg-white has-[:checked]:text-slate-950 hover:text-white transition-all duration-300">
                                    <input type="radio" name="trip_type" value="round_trip" class="hidden">
                                    <span>Pulang Pergi</span>
                                </label>
                            </div>

                            <div class="relative custom-dropdown">
                                <input type="hidden" name="total_passengers" id="input_passengers" value="1">

                                <div onclick="toggleDropdown(this)" class="flex items-center gap-2 bg-black/20 text-white border border-white/10 px-5 py-2.5 rounded-full text-xs font-semibold cursor-pointer transition-all hover:bg-black/30">
                                    <i data-lucide="users" class="w-3.5 h-3.5 text-red-400"></i>
                                    <span class="dropdown-label pr-4">1 Penumpang</span>
                                    <i data-lucide="chevron-down" class="w-3 h-3 text-white/60 transition-transform duration-300 arrow-icon"></i>
                                </div>

                                <div class="dropdown-menu absolute left-0 mt-2 w-48 bg-slate-900/95 backdrop-blur-xl border border-white/20 rounded-2xl p-1.5 shadow-xl opacity-0 scale-95 pointer-events-none transition-all duration-200 z-50">
                                    <div onclick="selectOption(this, '1', '1 Penumpang', 'input_passengers')" class="px-4 py-2 text-xs font-bold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">1 Penumpang</div>
                                    <div onclick="selectOption(this, '2', '2 Penumpang', 'input_passengers')" class="px-4 py-2 text-xs font-bold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">2 Penumpang</div>
                                    <div onclick="selectOption(this, '3', '3 Penumpang', 'input_passengers')" class="px-4 py-2 text-xs font-bold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">3 Penumpang</div>
                                    <div onclick="selectOption(this, '4', '4 Penumpang', 'input_passengers')" class="px-4 py-2 text-xs font-bold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">4 Penumpang</div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 bg-white/5 lg:bg-white/10 p-3 lg:p-2 rounded-2xl border border-white/10">
                            <div class="lg:col-span-4 flex flex-col justify-center px-4 py-3 bg-white/10 rounded-xl border border-white/5 focus-within:bg-white/20 transition-all relative custom-dropdown">
                                <input type="hidden" name="departure_airport_id" id="input_departure" required value="">
                                <label class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 mb-1 select-none">
                                    <i data-lucide="map-pin" class="w-3 h-3 text-red-400"></i> Dari (Asal)
                                </label>
                                <div onclick="toggleDropdown(this)" class="w-full text-sm font-semibold text-white cursor-pointer flex items-center justify-between py-0.5">
                                    <span class="dropdown-label text-white/40 font-light">Pilih Bandara Asal</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-white/40 arrow-icon transition-transform duration-300"></i>
                                </div>
                                <div class="dropdown-menu absolute left-0 right-0 top-[105%] bg-slate-900/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-1.5 shadow-2xl opacity-0 scale-95 pointer-events-none transition-all duration-200 z-50 max-h-48 overflow-y-auto">
                                    @foreach($airports as $airport)
                                        <div onclick="selectOption(this, '{{ $airport->id }}', '{{ $airport->city_name }} ({{ $airport->iata_code }})', 'input_departure')" class="px-4 py-3 text-sm font-semibold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">
                                            {{ $airport->city_name }} ({{ $airport->iata_code }})
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="lg:col-span-4 flex flex-col justify-center px-4 py-3 bg-white/10 rounded-xl border border-white/5 focus-within:bg-white/20 transition-all relative custom-dropdown">
                                <input type="hidden" name="arrival_airport_id" id="input_arrival" required value="">
                                <label class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 mb-1 select-none">
                                    <i data-lucide="navigation" class="w-3 h-3 text-red-400"></i> Ke (Tujuan)
                                </label>
                                <div onclick="toggleDropdown(this)" class="w-full text-sm font-semibold text-white cursor-pointer flex items-center justify-between py-0.5">
                                    <span class="dropdown-label text-white/40 font-light">Pilih Bandara Tujuan</span>
                                    <i data-lucide="chevron-down" class="w-4 h-4 text-white/40 arrow-icon transition-transform duration-300"></i>
                                </div>
                                <div class="dropdown-menu absolute left-0 right-0 top-[105%] bg-slate-900/95 backdrop-blur-2xl border border-white/10 rounded-2xl p-1.5 shadow-2xl opacity-0 scale-95 pointer-events-none transition-all duration-200 z-50 max-h-48 overflow-y-auto">
                                    @foreach($airports as $airport)
                                        <div onclick="selectOption(this, '{{ $airport->id }}', '{{ $airport->city_name }} ({{ $airport->iata_code }})', 'input_arrival')" class="px-4 py-3 text-sm font-semibold text-white rounded-xl hover:bg-white hover:text-slate-950 cursor-pointer transition-colors">
                                            {{ $airport->city_name }} ({{ $airport->iata_code }})
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="lg:col-span-2 flex flex-col justify-center px-4 py-3 bg-white/10 rounded-xl border border-white/5 focus-within:bg-white/20 transition-all relative">
                                <label class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 mb-1 select-none">
                                    <i data-lucide="calendar" class="w-3 h-3 text-red-400"></i> Pergi
                                </label>
                                <div class="relative flex items-center justify-between">
                                    <input type="date" name="departure_date" required min="{{ date('Y-m-d') }}" class="w-full bg-transparent text-sm font-semibold text-white outline-none cursor-pointer relative z-10 opacity-100 placeholder-white/40 py-0.5">
                                </div>
                            </div>

                            <div class="lg:col-span-2 flex items-center justify-center p-0.5 mt-2 lg:mt-0">
                                <button type="submit" class="w-full h-full min-h-[50px] bg-red-500 hover:bg-red-600 active:scale-98 text-white font-bold text-sm rounded-xl transition-all duration-300 shadow-lg shadow-red-500/20 py-3.5 lg:py-0 flex items-center justify-center gap-2 cursor-pointer">
                                    <span>Cari</span>
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </main>
        </div>

        <section class="w-full min-h-screen bg-white py-24 px-6 border-t border-white/5 flex-shrink-0">
            <div class="max-w-4xl mx-auto text-center space-y-4">
                <div class="inline-flex p-3 bg-black/5 border border-black/10 rounded-2xl text-red-400 mb-2">
                    <i data-lucide="arrow-down" class="w-6 h-6 animate-bounce"></i>
                </div>
                <h2 class="text-2xl md:text-4xl font-extrabold text-black tracking-tight">Section Pengetesan Scroll</h2>
                <p class="text-sm md:text-base text-black/60 max-w-lg mx-auto font-light">
                    Scroll ke atas dan ke bawah halaman ini. Jika warna komponen teks navbar otomatis memutih padat dan berubah warna tanpa menghilang, tandanya sistem transisi kamu sukses!
                </p>
                <div class="h-[60vh] w-full border border-dashed border-black/10 rounded-3xl mt-12 flex items-center justify-center bg-black/[0.01]">
                    <span class="text-xs font-mono text-black/30">Scroll Container Spacer (60vh)</span>
                </div>
            </div>
        </section>

    </div>

    <script>
        function toggleDropdown(element) {
            const parent = element.closest('.custom-dropdown');
            const menu = parent.querySelector('.dropdown-menu');
            const arrow = parent.querySelector('.arrow-icon');

            document.querySelectorAll('.dropdown-menu').forEach(item => {
                if (item !== menu) {
                    item.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                    const otherArrow = item.closest('.custom-dropdown').querySelector('.arrow-icon');
                    if (otherArrow) otherArrow.classList.remove('rotate-180');
                }
            });

            if (menu.classList.contains('pointer-events-none')) {
                menu.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                if (arrow) arrow.classList.add('rotate-180');
            } else {
                menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                if (arrow) arrow.classList.remove('rotate-180');
            }
        }

        function selectOption(itemElement, value, labelText, targetInputId) {
            const parent = itemElement.closest('.custom-dropdown');
            const inputTarget = document.getElementById(targetInputId);
            const labelDisplay = parent.querySelector('.dropdown-label');

            inputTarget.value = value;
            labelDisplay.innerText = labelText;
            labelDisplay.classList.remove('text-white/40', 'font-light');
            labelDisplay.classList.add('text-white', 'font-semibold');

            const menu = parent.querySelector('.dropdown-menu');
            const arrow = parent.querySelector('.arrow-icon');

            menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
            if (arrow) arrow.classList.remove('rotate-180');
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.custom-dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(menu => {
                    menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                });
                document.querySelectorAll('.arrow-icon').forEach(arrow => {
                    arrow.classList.remove('rotate-180');
                });
            }
        });

        lucide.createIcons();

        // MENGATUR DETEKSI SCROLL PADA WRAPPER DIV UTAMA (.overflow-y-auto)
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
    </script>
</body>

</html>