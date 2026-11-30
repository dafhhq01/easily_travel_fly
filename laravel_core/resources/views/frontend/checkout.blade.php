<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Penumpang — Easily Travel Fly</title>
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
        }

        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
        }

        .nav-scrolled .nav-icon {
            color: #ef4444 !important;
        }

        .nav-scrolled .nav-search-btn,
        .nav-scrolled .btn-masuk,
        .nav-scrolled .btn-dashboard {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #334155 !important;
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
                <div id="checkoutErrors" class="hidden"></div>
                <script>
                    window.addEventListener('load', function () {
                        // Data divalidasi dan dienkode lewat @json (Js::from), bukan dieksekusi sebagai HTML mentah.
                        // Render hanya melalui textContent untuk mencegah XSS pada konteks JavaScript.
                        const errors = @json($errors->all());
                        const message = errors.map(String).join('\n');
                        const el = document.getElementById('checkoutErrors');
                        el.textContent = message;
                        el.classList.remove('hidden');
                    });
                </script>
            @endif

            <div class="lg:col-span-2 flex flex-col gap-6">
                @if ($errors->any())
                    <div
                        style="background-color: #f8d7da; color: #721c24; padding: 15px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('checkout.store') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-col gap-6">
                    @csrf

                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="return_flight_id"
                        value="{{ isset($returnFlight) ? $returnFlight->id : '' }}">
                    <input type="hidden" name="total_passengers" value="{{ $totalPassengers }}">
                    <input type="hidden" name="trip_type" value="{{ $tripType }}">
                    <input type="hidden" name="insurance" value="{{ $hasInsurance }}">
                    <input type="hidden" name="baggage" value="{{ $hasBaggage }}">

                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-2 pb-1.5">
                            <i data-lucide="contact" class="w-4 h-4 text-red-500"></i>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Pemesan (Kontak)</h2>
                        </div>
                        <p class="text-xs text-slate-400 mb-5 pl-6 font-medium">E-Tiket resmi dan invoice rekap
                            penerbangan akan dikirim terpusat ke kontak ini.</p>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                                    Lengkap Pemesan</label>
                                <input type="text" name="contact_name" value="{{ auth()->user()->name }}" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Alamat
                                    Email Kontak</label>
                                <input type="email" name="contact_email" value="{{ auth()->user()->email }}" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                            <div class="md:col-span-2 flex flex-col gap-1.5">
                                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                    WhatsApp Aktif</label>
                                <input type="text" name="contact_phone" placeholder="Contoh: 08123456789" required
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                            </div>
                        </div>
                    </div>

                    @php
                        $adults = request('adults', 1);
                        $children = request('children', 0);
                        $infants = request('infants', 0);
                        $passengerIndex = 0;
                    @endphp

                    @for($i = 0; $i < $adults; $i++)
                        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col gap-5">
                            <div class="flex items-center justify-between border-b border-slate-50 pb-3.5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Penumpang
                                        #{{ $passengerIndex + 1 }}</h2>
                                </div>
                                <span
                                    class="text-[9px] font-bold uppercase tracking-wider bg-red-50 text-red-500 border border-red-100/60 px-2.5 py-1 rounded-md">
                                    Manifes Dewasa
                                </span>
                            </div>
                            <input type="hidden" name="passengers[{{ $passengerIndex }}][type]" value="adult">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                                        Lengkap (Sesuai Paspor / KTP)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][full_name]"
                                        value="{{ old('passengers.' . $passengerIndex . '.full_name') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        NIK KTP</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][ktp_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.ktp_number') }}" required
                                        placeholder="Masukkan 16 digit NIK"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        Paspor (Passport Number)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][passport_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.passport_number') }}" required
                                        placeholder="Contoh: AXXXXXX"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="image" class="w-3 h-3 text-slate-400"></i> Unggah Foto KTP
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][ktp_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden" id="ktp-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="file-text" class="w-3 h-3 text-slate-400"></i> Unggah Foto Halaman
                                        Depan Paspor
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][passport_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden"
                                        id="passport-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Tanggal
                                        Lahir</label>
                                    <input type="date" name="passengers[{{ $passengerIndex }}][dob]"
                                        value="{{ old('passengers.' . $passengerIndex . '.dob') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kewarganegaraan</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][nationality]"
                                        value="{{ old('passengers.' . $passengerIndex . '.nationality', 'Indonesia') }}"
                                        required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">No. HP
                                        Hubungan Darurat (Opsional)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][phone_emergency]"
                                        value="{{ old('passengers.' . $passengerIndex . '.phone_emergency') }}"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                            </div>
                        </div>
                        @php $passengerIndex++; @endphp
                    @endfor

                    @for($i = 0; $i < $children; $i++)
                        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col gap-5">
                            <div class="flex items-center justify-between border-b border-slate-50 pb-3.5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="user" class="w-4 h-4 text-slate-400"></i>
                                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Penumpang
                                        #{{ $passengerIndex + 1 }}</h2>
                                </div>
                                <span
                                    class="text-[9px] font-bold uppercase tracking-wider bg-amber-50 text-amber-600 border border-amber-100/60 px-2.5 py-1 rounded-md">
                                    Manifes Anak (2-11 Thn)
                                </span>
                            </div>
                            <input type="hidden" name="passengers[{{ $passengerIndex }}][type]" value="child">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                                        Lengkap (Sesuai Paspor / KTP)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][full_name]"
                                        value="{{ old('passengers.' . $passengerIndex . '.full_name') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        NIK KTP</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][ktp_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.ktp_number') }}" required
                                        placeholder="Masukkan 16 digit NIK"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        Paspor (Passport Number)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][passport_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.passport_number') }}" required
                                        placeholder="Contoh: AXXXXXX"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="image" class="w-3 h-3 text-slate-400"></i> Unggah Foto KTP
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][ktp_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden" id="ktp-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="file-text" class="w-3 h-3 text-slate-400"></i> Unggah Foto Halaman
                                        Depan Paspor
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][passport_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden"
                                        id="passport-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Tanggal
                                        Lahir</label>
                                    <input type="date" name="passengers[{{ $passengerIndex }}][dob]"
                                        value="{{ old('passengers.' . $passengerIndex . '.dob') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kewarganegaraan</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][nationality]"
                                        value="{{ old('passengers.' . $passengerIndex . '.nationality', 'Indonesia') }}"
                                        required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">No. HP
                                        Hubungan Darurat (Opsional)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][phone_emergency]"
                                        value="{{ old('passengers.' . $passengerIndex . '.phone_emergency') }}"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                            </div>
                        </div>
                        @php $passengerIndex++; @endphp
                    @endfor

                    @for($i = 0; $i < $infants; $i++)
                        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm flex flex-col gap-5">
                            <div class="flex items-center justify-between border-b border-slate-50 pb-3.5">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="baby" class="w-4 h-4 text-slate-400"></i>
                                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Penumpang
                                        #{{ $passengerIndex + 1 }}</h2>
                                </div>
                                <span
                                    class="text-[9px] font-bold uppercase tracking-wider bg-purple-50 text-purple-600 border border-purple-100/60 px-2.5 py-1 rounded-md">
                                    Manifes Bayi (< 2 Thn) </span>
                            </div>
                            <input type="hidden" name="passengers[{{ $passengerIndex }}][type]" value="infant">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                                        Lengkap (Sesuai Paspor / KTP)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][full_name]"
                                        value="{{ old('passengers.' . $passengerIndex . '.full_name') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        NIK KTP</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][ktp_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.ktp_number') }}" required
                                        placeholder="Masukkan 16 digit NIK"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                                        Paspor (Passport Number)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][passport_number]"
                                        value="{{ old('passengers.' . $passengerIndex . '.passport_number') }}" required
                                        placeholder="Contoh: AXXXXXX"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono tracking-wider outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="image" class="w-3 h-3 text-slate-400"></i> Unggah Foto KTP
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][ktp_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden" id="ktp-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 flex items-center gap-1">
                                        <i data-lucide="file-text" class="w-3 h-3 text-slate-400"></i> Unggah Foto Halaman
                                        Depan Paspor
                                    </label>
                                    <input type="file" name="passengers[{{ $passengerIndex }}][passport_file]" required
                                        accept=".jpg,.jpeg,.png,.pdf"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition">
                                    <p class="text-[10px] text-slate-400">
                                        Format JPG atau PNG • Maksimal 5 MB
                                    </p>

                                    <p class="text-[10px] text-amber-600 mt-1">
                                        Jika ukuran file lebih dari 5 MB, silakan kompres terlebih dahulu agar proses upload
                                        lebih cepat.
                                    </p>
                                    <p class="mt-2 text-xs text-emerald-600 hidden"
                                        id="passport-preview-{{ $passengerIndex }}">
                                    </p>
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Tanggal
                                        Lahir</label>
                                    <input type="date" name="passengers[{{ $passengerIndex }}][dob]"
                                        value="{{ old('passengers.' . $passengerIndex . '.dob') }}" required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="flex flex-col gap-1.5">
                                    <label
                                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kewarganegaraan</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][nationality]"
                                        value="{{ old('passengers.' . $passengerIndex . '.nationality', 'Indonesia') }}"
                                        required
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>

                                <div class="md:col-span-2 flex flex-col gap-1.5">
                                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">No. HP
                                        Hubungan Darurat (Opsional)</label>
                                    <input type="text" name="passengers[{{ $passengerIndex }}][phone_emergency]"
                                        value="{{ old('passengers.' . $passengerIndex . '.phone_emergency') }}"
                                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                                </div>
                            </div>
                        </div>
                        @php $passengerIndex++; @endphp
                    @endfor

                    <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-sm flex items-start gap-3">
                        <input type="checkbox" id="terms_agreement" name="terms_agreement" required value="1"
                            class="mt-1 w-4 h-4 text-slate-950 border-slate-300 rounded focus:ring-slate-950 cursor-pointer">
                        <label for="terms_agreement"
                            class="text-[11px] text-slate-500 font-medium leading-relaxed cursor-pointer select-none">
                            Saya dengan sadar menyetujui <span class="text-slate-950 font-bold hover:underline">Syarat &
                                Ketentuan Layanan</span> Easily Travel Fly, serta mematuhi seluruh klausul
                            <a href="{{ route('refund.policy') }}" target="_blank"
                                class="text-slate-950 font-bold hover:underline">
                                Kebijakan Pengembalian Dana (Return Ticket Official)
                            </a>
                            yang diatur oleh pihak maskapai terkait.
                        </label>
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-4 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group">
                        <span>Simpan & Amankan Tiket Saya</span>
                        <i data-lucide="arrow-right"
                            class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </form>
            </div>

            <div class="lg:sticky lg:top-24">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-50">
                        <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Rincian Penerbangan</h3>
                    </div>

                    <!-- ======= PENERBANGAN PERGI / RUTE 1 ======= -->
                    <div class="mb-2">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            {{ $tripType === 'multi_city' ? 'Rute 1 (Keberangkatan)' : 'Pergi' }}
                        </span>
                    </div>
                    <div class="flex items-start gap-3 mb-4">
                        @if($flight->airline->logo_path)
                            <img src="{{ asset('storage/' . $flight->airline->logo_path) }}"
                                class="w-10 h-10 object-contain border rounded-xl p-1 bg-white">
                        @endif
                        <div class="flex-1">
                            <h3 class="font-bold text-sm">{{ $flight->airline->name }}</h3>
                            <p class="text-[11px] text-slate-400 font-semibold">{{ $flight->flight_number }} •
                                {{ $flight->class }}
                            </p>
                        </div>
                    </div>

                    <div class="space-y-3 text-xs mb-3">
                        <div class="flex justify-between">
                            <div>
                                <div class="font-bold text-slate-900">
                                    {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                                </div>
                                <div class="text-slate-400">{{ $flight->departureAirport->iata_code }}</div>
                            </div>
                            <div class="text-center flex-1">
                                <div class="text-[10px] text-slate-400">Langsung</div>
                                <div class="border-t border-dashed border-slate-300 mt-2"></div>
                                <div class="text-[10px] text-slate-500 mt-1">
                                    {{ $flight->estimated_duration['long'] ?? '' }}
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-slate-900">
                                    {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                                </div>
                                <div class="text-slate-400">{{ $flight->arrivalAirport->iata_code }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5 text-[11px] text-slate-500 mb-4">
                        <div class="flex justify-between"><span>Pesawat</span><span
                                class="font-semibold text-slate-700">{{ $flight->airplane_name ?? 'Pesawat Komersil' }}</span>
                        </div>
                        <div class="flex justify-between"><span>Kapasitas Bagasi</span><span
                                class="font-semibold text-slate-700">{{ $flight->luggage_capacity ?? 20 }} kg</span>
                        </div>
                    </div>

                    <!-- ======= PENERBANGAN PULANG / RUTE 2 (JIKA ADA) ======= -->
                    @if(isset($returnFlight) && $returnFlight)
                        <div class="border-t border-slate-100 pt-4 mb-2 mt-2">
                            <span
                                class="text-[10px] font-bold {{ $tripType === 'multi_city' ? 'text-blue-500' : 'text-slate-400' }} uppercase tracking-wider">
                                {{ $tripType === 'multi_city' ? 'Rute 2 (Lanjutan)' : 'Pulang' }}
                            </span>
                        </div>
                        <div class="flex items-start gap-3 mb-4">
                            @if($returnFlight->airline->logo_path)
                                <img src="{{ asset('storage/' . $returnFlight->airline->logo_path) }}"
                                    class="w-10 h-10 object-contain border rounded-xl p-1 bg-white">
                            @endif
                            <div class="flex-1">
                                <h3 class="font-bold text-sm">{{ $returnFlight->airline->name }}</h3>
                                <p class="text-[11px] text-slate-400 font-semibold">{{ $returnFlight->flight_number }} •
                                    {{ $returnFlight->class }}
                                </p>
                            </div>
                        </div>

                        <div class="space-y-3 text-xs mb-3">
                            <div class="flex justify-between">
                                <div>
                                    <div class="font-bold text-slate-900">
                                        {{ \Carbon\Carbon::parse($returnFlight->departure_time)->format('H:i') }}
                                    </div>
                                    <div class="text-slate-400">{{ $returnFlight->departureAirport->iata_code }}</div>
                                </div>
                                <div class="text-center flex-1">
                                    <div class="text-[10px] text-slate-400">Langsung</div>
                                    <div class="border-t border-dashed border-slate-300 mt-2"></div>
                                    <div class="text-[10px] text-slate-500 mt-1">
                                        {{ $returnFlight->estimated_duration['long'] ?? '' }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-slate-900">
                                        {{ \Carbon\Carbon::parse($returnFlight->arrival_time)->format('H:i') }}
                                    </div>
                                    <div class="text-slate-400">{{ $returnFlight->arrivalAirport->iata_code }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5 text-[11px] text-slate-500 mb-4">
                            <div class="flex justify-between"><span>Pesawat</span><span
                                    class="font-semibold text-slate-700">{{ $returnFlight->airplane_name ?? 'Pesawat Komersil' }}</span>
                            </div>
                            <div class="flex justify-between"><span>Kapasitas Bagasi</span><span
                                    class="font-semibold text-slate-700">{{ $returnFlight->luggage_capacity ?? 20 }}
                                    kg</span></div>
                        </div>
                    @endif

                    <!-- ======= RINGKASAN HARGA ======= -->
                    <!-- ======= RINGKASAN HARGA ======= -->
                    <div class="border-t border-slate-50 pt-4 flex flex-col gap-3 text-xs font-semibold text-slate-500">
                        <div class="space-y-1">
                            <div class="flex justify-between">
                                <span>{{ $tripType === 'multi_city' ? 'Tarif Rute 1' : 'Tarif Tiket Pergi' }}
                                    ({{ $totalPassengers }} Org)</span>
                                <span>IDR {{ number_format($flight->price * $totalPassengers, 0, ',', '.') }}</span>
                            </div>

                            @if(isset($returnFlight) && $returnFlight)
                                <div class="flex justify-between">
                                    <span>{{ $tripType === 'multi_city' ? 'Tarif Rute 2' : 'Tarif Tiket Pulang' }}
                                        ({{ $totalPassengers }} Org)</span>
                                    <span>IDR
                                        {{ number_format($returnFlight->price * $totalPassengers, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between font-bold text-slate-900 pt-1">
                                <span>Subtotal Tiket</span>
                                <span>IDR
                                    {{ number_format(($flight->price * $totalPassengers) + (isset($returnFlight) ? $returnFlight->price * $totalPassengers : 0), 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2 mt-4">
                            @php
                                // Tentukan pengali berdasarkan jenis tiket
                                $tripMultiplier = (isset($returnFlight) && $returnFlight) ? 2 : 1;
                            @endphp

                            <div class="flex justify-between text-slate-500">
                                <span>Asuransi Travel (Full)</span>
                                <span>{{ $hasInsurance ? ($totalPassengers * $tripMultiplier) : 0 }} × IDR 75.000</span>
                            </div>
                            <div class="flex justify-between font-semibold mb-2">
                                <span>Total Perlindungan</span>
                                <span>IDR
                                    {{ number_format($hasInsurance ? (75000 * $totalPassengers * $tripMultiplier) : 0, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-slate-500 border-t border-slate-100/60 pt-2 mt-1">
                                <span>Kapasitas Ekstra Bagasi</span>
                                <span>{{ $hasBaggage ? ($totalPassengers * $tripMultiplier) : 0 }} × IDR 150.000</span>
                            </div>
                            <div class="flex justify-between font-semibold">
                                <span>Total Ekstra Bagasi</span>
                                <span class="text-slate-900 font-bold">IDR
                                    {{ number_format($hasBaggage ? (150000 * $totalPassengers * $tripMultiplier) : 0, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex flex-col border-t border-slate-100 pt-4 mt-2 gap-1.5">
                            <div class="flex justify-between items-baseline">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total
                                    Invoice</span>
                                <span class="text-xl font-extrabold text-slate-950 font-mono tracking-tight">
                                    IDR {{ number_format($grandTotal, 0, ',', '.') }}
                                </span>
                            </div>
                            <p class="mt-2 flex items-center gap-1.5 text-[11px] text-slate-500">
                                <i data-lucide="badge-check" class="w-3.5 h-3.5 text-emerald-500"></i>
                                Sudah termasuk pajak dan biaya layanan platform.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- ========================================================= -->
    <!-- GLOBAL MODAL NOTIFICATION -->
    <!-- ========================================================= -->

    <div id="notificationModal"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm hidden z-[9999] flex items-center justify-center p-4">

        <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden transform transition-all">

            <div class="px-4 pt-5 pb-3">
                <div class="flex items-start gap-3">
                    <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center">
                        <i data-lucide="triangle-alert" class="w-5 h-5 text-red-500"></i>
                    </div>
                    <div>
                        <h2 class="font-bold text-lg text-slate-900 leading-tight">
                            Ukuran File Terlalu Besar
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            File yang dipilih melebihi batas upload.
                        </p>
                    </div>
                </div>
            </div>

            <div class="px-4 py-2 space-y-3">
                <div class="rounded-xl bg-slate-50 border border-slate-100 p-3 space-y-2 text-xs">
                    <div class="flex justify-between items-center gap-4">
                        <span class="text-slate-500 flex-shrink-0">Nama File</span>
                        <span id="modalFileName" class="font-semibold text-slate-900 truncate max-w-[180px] text-right">
                            Nama.trashed-1775114115-IMG_20260303_141455.jpg
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Ukuran</span>
                        <span id="modalFileSize" class="font-bold text-red-500">5.89 MB</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-slate-500">Maksimal</span>
                        <span class="font-semibold text-slate-700">5 MB</span>
                    </div>
                </div>

                <div class="rounded-xl bg-amber-50/60 border border-amber-100 p-3">
                    <div class="flex gap-2.5 items-start">
                        <i data-lucide="info" class="w-4 h-4 text-amber-500 mt-0.5 flex-shrink-0"></i>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Agar proses upload lebih cepat, silakan kompres file terlebih dahulu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex gap-2 px-4 py-4 mt-2 bg-slate-50/50 border-t border-slate-100">
                <button onclick="closeNotification()"
                    class="flex-1 text-center bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs py-2.5 rounded-xl transition shadow-sm">
                    Batalkan
                </button>
                <a id="notificationLink" target="_blank"
                    class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white font-semibold text-xs py-2.5 rounded-xl transition shadow-sm shadow-red-100">
                    Kompres File
                </a>
            </div>

        </div>
    </div>

    <script>
        lucide.createIcons();

        const navbar = document.getElementById("navbar");

        if (navbar) {
            window.addEventListener("scroll", () => {
                if (window.pageYOffset > 25) {
                    navbar.classList.add("nav-scrolled");
                } else {
                    navbar.classList.remove("nav-scrolled");
                }
            });
        }

        const MAX_SIZE = 5 * 1024 * 1024;

        document.querySelectorAll('input[type="file"]').forEach(input => {

            input.addEventListener("change", function () {

                const file = this.files[0];

                if (!file) return;

                // =========================
                // FILE TERLALU BESAR
                // =========================

                if (file.size > MAX_SIZE) {

                    this.value = "";

                    showNotification(file);

                    return;
                }

                // =========================
                // PREVIEW FILE
                // =========================

                const index = this.name.match(/\d+/)[0];

                const preview = document.getElementById(

                    this.name.includes("ktp")

                        ? `ktp-preview-${index}`

                        : `passport-preview-${index}`

                );

                preview.classList.remove("hidden");

                preview.innerHTML = `
                <div class="flex items-center gap-2 text-emerald-600">
                    <i data-lucide="badge-check" class="w-4 h-4"></i>

                    <div>

                        <div class="font-bold text-xs">
                            ${file.name}
                        </div>

                        <div class="text-[11px]">
                            ${(file.size / 1024 / 1024).toFixed(2)} MB
                        </div>

                    </div>

                </div>
            `;

                lucide.createIcons();

            });

        });


        // =========================
        // OPEN MODAL
        // =========================

        function showNotification(file) {

            document.getElementById("modalFileName").textContent =
                file.name;

            document.getElementById("modalFileSize").textContent =
                (file.size / 1024 / 1024).toFixed(2) + " MB";

            document.getElementById("notificationLink").href =
                "https://squoosh.app";

            document.getElementById("notificationModal")
                .classList.remove("hidden");

        }

        // =========================
        // CLOSE MODAL
        // =========================

        function closeNotification() {

            document.getElementById("notificationModal")
                .classList.add("hidden");

        }

        document.getElementById("notificationModal")
            .addEventListener("click", function (e) {

                if (e.target === this) {

                    closeNotification();

                }

            });

        document.addEventListener("keydown", function (e) {

            if (e.key === "Escape") {

                closeNotification();

            }

        });
    </script>
</body>

</html>