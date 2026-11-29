<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penerbangan {{ $airline->name }} — Easily Travel Fly</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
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

        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
        }
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col relative">
    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <nav id="navbar" class="w-full fixed top-0 left-0 z-50 h-14 md:h-16 bg-transparent border-b border-transparent transition-all duration-300 flex items-center">
        <div class="w-full max-w-7xl mx-auto px-4 md:px-12 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-base md:text-xl font-extrabold tracking-tight text-white flex items-center gap-1.5 md:gap-2 transition-colors duration-300 nav-text">
                <div class="w-7 h-7 md:w-8 md:h-8 rounded-lg overflow-hidden shadow-xs border border-white/30 bg-white shrink-0">
                    <img src="{{ asset('storage/logos/logo.jpeg') }}" alt="Logo Easily Travel Fly" class="w-full h-full object-cover">
                </div>
                <span>Easily Travel Fly</span>
            </a>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 bg-white/10 text-white border border-white/20 px-3 py-1.5 md:px-4 md:py-2 rounded-full backdrop-blur-md hover:bg-white hover:text-black transition-all duration-300 shadow-xs">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-red-500"></i>
                <span class="hidden sm:inline">Kembali ke Beranda</span>
            </a>
        </div>
    </nav>

    <div class="relative z-10 flex-grow flex flex-col pt-16 md:pt-20 px-4 md:px-6 max-w-5xl w-full mx-auto mb-16 gap-6">
        <header class="bg-white border border-slate-200 rounded-2xl p-5 md:p-6 shadow-md mt-4 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-20 items-center justify-center rounded-xl border border-slate-100 bg-white p-2">
                    @if ($airline->logo_path)
                        <img src="{{ asset('storage/' . $airline->logo_path) }}" alt="{{ $airline->name }}" class="max-h-10 w-full object-contain">
                    @else
                        <span class="text-center text-[9px] font-bold uppercase tracking-wider text-slate-400">{{ $airline->iata_code }}</span>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Semua penerbangan maskapai</p>
                    <h1 class="mt-1 text-xl md:text-2xl font-extrabold tracking-tight text-slate-950">{{ $airline->name }}</h1>
                </div>
            </div>
            <span class="self-start rounded-full bg-red-500 px-4 py-2 text-[10px] font-bold uppercase tracking-wider text-white md:self-auto">
                {{ $flights->count() }} Penerbangan
            </span>
        </header>

        <main class="flex flex-col gap-6">
            <section class="w-full rounded-2xl border border-slate-100 bg-white p-4 shadow-xs md:p-5">
                <div class="mb-3.5 flex items-center gap-2 border-b border-slate-50 pb-2">
                    <i data-lucide="calendar-days" class="h-4 w-4 text-red-500"></i>
                    <h2 class="text-xs font-extrabold uppercase tracking-tight text-slate-900">Pilih Tanggal Keberangkatan</h2>
                </div>

                <div class="relative group">
                    <div class="mb-2 flex items-center justify-between px-1 text-[10px] font-bold uppercase tracking-wider text-slate-400 md:hidden">
                        <span class="flex items-center gap-1">
                            <i data-lucide="arrow-left-right" class="h-3 w-3 text-red-500"></i>
                            Geser untuk tanggal lain
                        </span>
                    </div>
                    <div class="flex snap-x items-center gap-2.5 overflow-x-auto pb-2 scrollbar-none md:grid md:grid-cols-7 md:gap-3">
                        @foreach ($dateTabs as $tab)
                            <a href="{{ request()->fullUrlWithQuery(['date' => $tab['date_string']]) }}"
                                class="flex min-w-[72px] w-full snap-start cursor-pointer flex-col items-center justify-center rounded-xl border py-3 transition-all duration-150 active:scale-95 sm:min-w-[85px] md:min-w-0
                                {{ $tab['is_active'] ? 'border-slate-950 bg-slate-950 font-bold text-white shadow-xs' : 'border-slate-200/60 bg-slate-50 text-slate-600 hover:border-slate-900 hover:bg-white' }}">
                                <span class="text-[9px] font-bold uppercase tracking-wider opacity-70">{{ $tab['day_name'] }}</span>
                                <span class="mt-0.5 text-base font-extrabold tracking-tight">{{ $tab['day_number'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            @if ($flights->isEmpty())
                <div class="rounded-2xl border border-slate-100 bg-white px-6 py-16 text-center shadow-xs">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-xl border border-red-100/60 bg-red-50 text-red-500">
                        <i data-lucide="plane" class="h-5 w-5"></i>
                    </div>
                    <h3 class="text-base font-bold tracking-tight text-slate-900">Tidak Ada Jadwal Penerbangan</h3>
                    <p class="mx-auto mt-1 max-w-sm text-xs font-medium leading-relaxed text-slate-400">
                        Belum ada penerbangan {{ $airline->name }} yang tersedia pada tanggal ini. Silakan pilih tanggal lain.
                    </p>
                    <a href="{{ route('home') }}" class="mt-5 inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-slate-200 bg-slate-50 px-5 py-2.5 text-xs font-bold text-slate-700 transition hover:bg-slate-100 active:scale-95">
                        <i data-lucide="home" class="h-3.5 w-3.5"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            @else
                <div class="flex flex-col gap-4">
                    @foreach ($flights as $flight)
                        <div class="flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-xs transition duration-200 hover:border-slate-200">
                            <div class="flex flex-col justify-between gap-6 p-5 md:flex-row md:items-center md:p-6">
                                <div class="flex min-w-[220px] items-center gap-4">
                                    @if ($airline->logo_path)
                                        <img src="{{ asset('storage/' . $airline->logo_path) }}" alt="Logo {{ $airline->name }}" class="h-12 w-12 rounded-xl border border-slate-100 bg-white object-contain p-1">
                                    @else
                                        <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 text-[9px] font-bold uppercase tracking-widest text-slate-400">{{ $airline->iata_code }}</div>
                                    @endif
                                    <div>
                                        <h4 class="text-base font-bold text-slate-900">{{ $airline->name }}</h4>
                                        <div class="mt-0.5 flex items-center gap-1.5">
                                            <span class="font-mono text-xs font-semibold tracking-wide text-slate-400">{{ $flight->flight_number }}</span>
                                            <span class="h-1 w-1 rounded-full bg-slate-200"></span>
                                            <span class="rounded bg-red-50 px-1.5 py-0.5 text-[9px] font-bold uppercase tracking-wide text-red-500">{{ $flight->class }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex flex-1 items-center justify-between gap-4 px-2 md:justify-start md:gap-8">
                                    <div class="text-left">
                                        <span class="block font-mono text-lg font-bold tracking-tight text-slate-950">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</span>
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $flight->departureAirport->iata_code }}</span>
                                    </div>
                                    <div class="flex max-w-[140px] flex-1 flex-col items-center">
                                        <span class="text-[9px] font-bold uppercase tracking-widest text-slate-400">Langsung</span>
                                        <div class="relative my-1.5 h-[2px] w-full bg-slate-100">
                                            <div class="absolute left-1/2 top-1/2 h-2 w-2 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-red-500 shadow-xs"></div>
                                        </div>
                                        <div class="flex items-center gap-2 text-[10px] font-medium text-slate-400">
                                            <span class="flex items-center gap-0.5"><i data-lucide="luggage" class="h-3 w-3 text-slate-300"></i>{{ $flight->luggage_capacity }}kg</span>
                                            <span class="h-1 w-1 rounded-full bg-slate-200"></span>
                                            <span class="font-bold text-amber-600">Sisa {{ $flight->available_seats }} Kursi</span>
                                        </div>
                                        <span class="font-mono text-[10px] text-slate-500">{{ $flight->estimated_duration['short'] }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="block font-mono text-lg font-bold tracking-tight text-slate-950">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</span>
                                        <span class="text-xs font-bold uppercase tracking-wider text-slate-400">{{ $flight->arrivalAirport->iata_code }}</span>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3 border-t border-slate-100 pt-4 md:flex-col md:items-end md:justify-center md:border-t-0 md:pt-0">
                                    <div class="md:text-right">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Harga per orang</span>
                                        <span class="font-mono text-lg font-extrabold tracking-tight text-slate-950">IDR {{ number_format($flight->price, 0, ',', '.') }}</span>
                                    </div>
                                    <a href="{{ route('flights.show', $flight->id) }}" class="flex cursor-pointer items-center gap-1 rounded-xl bg-slate-950 px-4 py-2.5 text-xs font-bold text-white shadow-xs transition hover:bg-red-600 active:scale-95">
                                        Lihat Detail
                                        <i data-lucide="arrow-right" class="h-3.5 w-3.5"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
