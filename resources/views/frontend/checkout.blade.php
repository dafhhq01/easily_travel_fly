<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Penumpang — Easily Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc; /* Slate 50 ultra clean */
        }

        /* State transisi navbar memutih padat saat di-scroll */
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        /* PERBAIKAN WARNA TEKS LOGO & UTAMA */
        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
        }

        .nav-scrolled .nav-icon {
            color: #ef4444 !important;
        }

        /* PERBAIKAN TOMBOL NAVIGASI LAINNYA */
        .nav-scrolled .nav-search-btn,
        .nav-scrolled .btn-masuk,
        .nav-scrolled .btn-dashboard {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
        }
        .nav-scrolled .nav-search-btn:hover,
        .nav-scrolled .btn-masuk:hover,
        .nav-scrolled .btn-dashboard:hover {
            background: #0f172a !important;
            color: #ffffff !important;
            border-color: #0f172a !important;
        }

        /* Hilangkan panah default select bawaan browser */
        select {
            background-image: none !important;
        }
    </style>
</head>

<body class="text-slate-900 antialiased relative bg-[#f8fafc]">

    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <x-navbar />

    <div class="relative z-10 max-w-7xl w-full mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-12">
        <main class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start w-full">

            @if ($errors->any())
                <div class="lg:col-span-3 bg-red-50 border border-red-200/60 text-red-700 px-5 py-4 rounded-2xl text-xs font-bold shadow-xs flex flex-col gap-2">
                    <div class="flex items-center gap-2 text-sm">
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-red-500"></i>
                        <span>Gagal menyimpan data, mohon cek kembali rincian kolom form:</span>
                    </div>
                    <ul class="list-disc pl-9 space-y-0.5 font-semibold text-red-600/90">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="lg:col-span-2 flex flex-col gap-6">
                <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col gap-6">
                    @csrf
                    
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="total_passengers" value="{{ $totalPassengers }}">
                    <input type="hidden" name="insurance" value="{{ $hasInsurance }}">
                    <input type="hidden" name="baggage_price" value="{{ $baggagePrice }}">

                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-2 pb-1.5">
                            <i data-lucide="contact" class="w-4 h-4 text-red-500"></i>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Pemesan (Kontak)</h2>
                        </div>
                        <p class="text-xs text-slate-400 mb-5 pl-6 font-medium">E-Tiket resmi dan invoice rekap jastip penerbangan akan dikirim terpusat ke kontak ini.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Lengkap Pemesan</label>
                                <input type="text" name="contact_name" value="{{ auth()->user()->name }}" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Alamat Email Kontak</label>
                                <input type="email" name="contact_email" value="{{ auth()->user()->email }}" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                            <div class="md:col-span-2 flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor WhatsApp Aktif</label>
                                <input type="text" name="contact_phone" placeholder="Contoh: 08123456789" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                        </div>
                    </div>

                    @for($i = 0; $i < $totalPassengers; $i++)
                        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                            <div class="flex items-center justify-between border-b border-slate-50 pb-3.5 mb-5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Penumpang #{{ $i + 1 }}</h2>
                                </div>
                                <span class="text-[9px] font-bold uppercase tracking-wider bg-red-50 text-red-500 border border-red-100/60 px-2.5 py-1 rounded-md">
                                    Adult (Dewasa)
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Lengkap (Sesuai KTP / Paspor)</label>
                                    <input type="text" name="passengers[{{ $i }}][full_name]" value="{{ old('passengers.' . $i . '.full_name') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Tipe Dokumen Identitas</label>
                                    <div class="relative flex items-center">
                                        <select name="passengers[{{ $i }}][id_type]"
                                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:border-slate-300 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                                            <option value="ktp" {{ old('passengers.' . $i . '.id_type') == 'ktp' ? 'selected' : '' }}>KTP (NIK Domestik)</option>
                                            <option value="passport" {{ old('passengers.' . $i . '.id_type') == 'passport' ? 'selected' : '' }}>Paspor (Internasional)</option>
                                        </select>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                                    </div>
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor Nomor Identitas ID</label>
                                    <input type="text" name="passengers[{{ $i }}][id_number]" value="{{ old('passengers.' . $i . '.id_number') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Tanggal Lahir</label>
                                    <input type="date" name="passengers[{{ $i }}][dob]" value="{{ old('passengers.' . $i . '.dob') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kewarganegaraan</label>
                                    <input type="text" name="passengers[{{ $i }}][nationality]" value="{{ old('passengers.' . $i . '.nationality', 'Indonesia') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">No. HP Hubungan Darurat (Opsional)</label>
                                    <input type="text" name="passengers[{{ $i }}][phone_emergency]" value="{{ old('passengers.' . $i . '.phone_emergency') }}"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                            </div>
                        </div>
                    @endfor

                    <button type="submit"
                        class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-4 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group">
                        <span>Simpan & Amankan Tiket Jastip Saya</span>
                        <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </form>
            </div>

            <div class="lg:sticky lg:top-24">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-50">
                        <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Rincian Penerbangan</h3>
                    </div>
                    
                    <div class="font-bold text-base text-slate-900 tracking-tight mb-0.5">{{ $flight->airline->name }}</div>
                    <div class="text-xs text-slate-400 font-bold font-mono tracking-wide mb-4">
                        {{ $flight->departureAirport->city_name }} ({{ $flight->departureAirport->iata_code }}) 
                        <span class="text-slate-300 font-normal">→</span> 
                        {{ $flight->arrivalAirport->city_name }} ({{ $flight->arrivalAirport->iata_code }})
                    </div>

                    <div class="border-t border-slate-50 pt-4 flex flex-col gap-3 text-xs font-semibold text-slate-500">
                        <div class="flex justify-between">
                            <span>Tarif Tiket Dasar ({{ $totalPassengers }}x)</span>
                            <span class="text-slate-900 font-bold">IDR {{ number_format($flight->price * $totalPassengers, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Biaya Jasa Perlindungan</span>
                            <span class="text-slate-900 font-bold">IDR {{ number_format($hasInsurance ? (50000 * $totalPassengers) : 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Kapasitas Ekstra Bagasi</span>
                            <span class="text-slate-900 font-bold">IDR {{ number_format($baggagePrice, 0, ',', '.') }}</span>
                        </div>
                        
                        <div class="flex justify-between items-baseline border-t border-slate-100 pt-4 mt-2">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Invoice</span>
                            <span class="text-xl font-extrabold text-slate-950 font-mono tracking-tight">
                                IDR {{ number_format($grandTotal, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <script>
        lucide.createIcons();

        const navbar = document.getElementById('navbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.pageYOffset > 25 || document.documentElement.scrollTop > 25) {
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.remove('nav-scrolled');
                }
            });
        }
    </script>
</body>

</html>