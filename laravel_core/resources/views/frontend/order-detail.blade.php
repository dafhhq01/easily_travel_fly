<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #{{ $booking->booking_code }} — Easily Travel Fly</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }

        /* State transisi navbar memutih padat saat di-scroll */
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        /* FIX LOGO & TEXT AGAR GELAP SAAT SCROLL */
        .nav-scrolled .nav-text,
        .nav-scrolled .nav-text span {
            color: #0f172a !important;
        }

        .nav-scrolled .nav-icon {
            color: #ef4444 !important;
        }

        /* FIX TOMBOL NAVBAR SAAT SCROLL */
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
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col relative bg-[#f8fafc]">

    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <x-navbar />

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-20 md:pt-24 pb-12 flex flex-col gap-6 relative z-10">

        <div
            class="bg-white border border-slate-100 p-5 md:p-6 rounded-2xl shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-bold text-red-500 hover:text-red-600 transition mb-1">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke Dashboard
                </a>
                <h1 class="text-xl font-extrabold text-slate-900 tracking-tight mt-0.5">Detail Transaksi Penerbangan
                </h1>
            </div>
            <span
                class="font-mono font-bold text-xs bg-slate-50 border border-slate-200 px-3.5 py-1.5 rounded-xl text-slate-700 tracking-wider shadow-xs">
                #{{ $booking->booking_code }}
            </span>
        </div>

        @if($booking->order_status == 'ticket_uploaded' && $booking->ticket_file_path)
            <div
                class="bg-emerald-50 border border-emerald-200/60 rounded-2xl p-4 shadow-xs flex items-center gap-4 relative overflow-hidden">
                <div class="absolute right-0 top-0 opacity-10 pointer-events-none">
                    <i data-lucide="plane" class="w-32 h-32 -mt-4 -mr-4 text-emerald-900"></i>
                </div>
                <div
                    class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm relative z-10">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <div class="relative z-10">
                    <h3 class="text-xs md:text-sm font-extrabold text-emerald-900 tracking-tight">Hore! E-Ticket Anda Sudah
                        Terbit</h3>
                    <p class="text-[11px] md:text-xs text-emerald-700 font-medium mt-0.5 leading-relaxed">
                        Pembayaran berhasil dikonfirmasi. Silakan lihat bagian "Rincian Invoice" di kolom kanan untuk
                        mengunduh file PDF tiket Anda.
                    </p>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <div class="lg:col-span-2 flex flex-col gap-5">

                @if($booking->admin_notes)
                    <div
                        class="bg-white border border-slate-100 border-l-4 border-l-blue-500 rounded-2xl p-5 shadow-sm flex items-start gap-4">
                        <div
                            class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i data-lucide="message-square-text" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h3 class="text-[10px] font-extrabold text-slate-900 uppercase tracking-wider mb-1">Informasi
                                Penting</h3>
                            <p class="text-xs text-slate-600 font-medium leading-relaxed whitespace-pre-line break-words">
                                {{ $booking->admin_notes }}
                            </p>
                        </div>
                    </div>
                @endif
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs">
                    <h3
                        class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-1.5">
                        <i data-lucide="map" class="w-4 h-4 text-slate-400"></i> Rute Informasi Penerbangan
                    </h3>

                    <div
                        class="p-4 bg-slate-900 text-white rounded-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 relative overflow-hidden mb-3">
                        <div>
                            <span
                                class="text-[9px] bg-red-500 text-white font-extrabold px-1.5 py-0.5 rounded uppercase tracking-wider">Pergi</span>
                            <h4 class="font-extrabold text-sm mt-1.5">{{ $booking->flight->airline->name }} • <span
                                    class="font-mono text-xs text-slate-300">{{ $booking->flight->flight_number }}</span>
                            </h4>
                            <p class="text-xs font-mono font-bold text-slate-300 mt-0.5">
                                {{ $booking->flight->departureAirport->city_name }}
                                ({{ $booking->flight->departureAirport->iata_code }}) →
                                {{ $booking->flight->arrivalAirport->city_name }}
                                ({{ $booking->flight->arrivalAirport->iata_code }})
                            </p>
                        </div>
                        <div class="sm:text-right">
                            <span class="text-[9px] font-bold text-slate-400 block uppercase">Jadwal
                                Keberangkatan</span>
                            <span
                                class="text-xs font-bold text-white">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d M Y — H:i') }}
                                WIB</span>
                        </div>
                    </div>

                    @if($booking->return_flight_id && $booking->returnFlight)
                        <div
                            class="p-4 bg-white border border-slate-200 text-slate-900 rounded-xl flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 relative overflow-hidden">
                            <div>
                                <span
                                    class="text-[9px] bg-blue-600 text-white font-extrabold px-1.5 py-0.5 rounded uppercase tracking-wider">Pulang</span>
                                <h4 class="font-extrabold text-sm mt-1.5">{{ $booking->returnFlight->airline->name }} •
                                    <span
                                        class="font-mono text-xs text-slate-500">{{ $booking->returnFlight->flight_number }}</span>
                                </h4>
                                <p class="text-xs font-mono font-bold text-slate-600 mt-0.5">
                                    {{ $booking->returnFlight->departureAirport->city_name }}
                                    ({{ $booking->returnFlight->departureAirport->iata_code }}) →
                                    {{ $booking->returnFlight->arrivalAirport->city_name }}
                                    ({{ $booking->returnFlight->arrivalAirport->iata_code }})
                                </p>
                            </div>
                            <div class="sm:text-right">
                                <span class="text-[9px] font-bold text-slate-400 block uppercase">Jadwal Kepulangan</span>
                                <span
                                    class="text-xs font-bold text-slate-900">{{ \Carbon\Carbon::parse($booking->returnFlight->departure_time)->translatedFormat('d M Y — H:i') }}
                                    WIB</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs">
                    <h3
                        class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4 flex items-center gap-1.5">
                        <i data-lucide="users" class="w-4 h-4 text-slate-400"></i> Manifes Penumpang
                        ({{ count($booking->passengers) }} Orang)
                    </h3>
                    <div class="space-y-3">
                        @foreach($booking->passengers as $p)
                            <div
                                class="p-4 bg-slate-50 border border-slate-200/60 rounded-xl grid grid-cols-2 gap-3 text-xs">
                                <div class="col-span-2 sm:col-span-1">
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block mb-0.5">Nama
                                        Lengkap</span>
                                    <span class="font-bold text-slate-800">{{ $p->title }} {{ $p->full_name }}</span>
                                </div>
                                <div>
                                    <span
                                        class="text-[9px] font-bold text-slate-400 uppercase block mb-0.5">Kewarganegaraan</span>
                                    <span class="font-semibold text-slate-700 uppercase">{{ $p->nationality }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] font-bold text-slate-400 uppercase block mb-0.5">Identitas
                                        NIK/KTP</span>
                                    <span
                                        class="font-mono font-semibold text-slate-700">{{ $p->ktp_number ?? 'Tidak Mengisi' }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-col gap-5">
                <div class="bg-white border border-slate-100 rounded-2xl p-5 shadow-xs">
                    <h3
                        class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3 pb-2 border-b border-slate-100 flex items-center gap-1.5">
                        <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i> Ringkasan Invoice
                    </h3>

                    <div class="space-y-3.5 text-xs font-semibold text-slate-600">
                        <div class="flex justify-between">
                            <span>Tiket Pergi</span>
                            <span class="text-slate-900 font-bold">IDR
                                {{ number_format($booking->flight->price * count($booking->passengers), 0, ',', '.') }}</span>
                        </div>

                        @if($booking->return_flight_id && $booking->returnFlight)
                            <div class="flex justify-between pt-1">
                                <span>Tiket Pulang</span>
                                <span class="text-slate-900 font-bold">IDR
                                    {{ number_format($booking->returnFlight->price * count($booking->passengers), 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between pt-1 border-t border-slate-100">
                            <div class="flex flex-col">
                                <span>Bagasi Ekstra (5KG)</span>
                                <span
                                    class="text-[9px] font-bold text-slate-400 uppercase">{{ count($booking->passengers) }}
                                    Orang ×
                                    {{ $booking->trip_type == 'round_trip' ? '2 Perjalanan' : '1 Perjalanan' }}</span>
                            </div>
                            <span
                                class="{{ $booking->baggage_price > 0 ? 'text-amber-600' : 'text-slate-400' }} font-bold">
                                {{ $booking->baggage_price > 0 ? '+ IDR ' . number_format($booking->baggage_price, 0, ',', '.') : 'IDR 0' }}
                            </span>
                        </div>

                        <div class="flex justify-between pt-1">
                            <div class="flex flex-col">
                                <span>Asuransi Perjalanan</span>
                                <span
                                    class="text-[9px] font-bold text-slate-400 uppercase">{{ count($booking->passengers) }}
                                    Orang ×
                                    {{ $booking->trip_type == 'round_trip' ? '2 Perjalanan' : '1 Perjalanan' }}</span>
                            </div>
                            <span
                                class="{{ $booking->insurance_price > 0 ? 'text-blue-600' : 'text-slate-400' }} font-bold">
                                {{ $booking->insurance_price > 0 ? '+ IDR ' . number_format($booking->insurance_price, 0, ',', '.') : 'IDR 0' }}
                            </span>
                        </div>

                        <div class="pt-4 border-t-2 border-slate-100 flex justify-between items-end">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total
                                Bayar</span>
                            <span class="text-base font-extrabold text-slate-900 font-mono">IDR
                                {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100">
                        @if($booking->order_status == 'ticket_uploaded' && $booking->ticket_file_path)
                            <button type="button" onclick="openTicketModal()"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-xl text-center transition tracking-wide shadow-xs flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i> <span>Kelola E-Ticket</span>
                            </button>
                        @elseif($booking->order_status == 'awaiting_ticket')
                            <a href="{{ route('checkout.review', $booking->id) }}"
                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs py-3 rounded-xl text-center transition tracking-wide shadow-xs flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> <span>Selesaikan Pembayaran</span>
                            </a>
                        @else
                            <div
                                class="w-full bg-slate-50 text-slate-400 border border-slate-200/60 font-bold text-xs py-3 rounded-xl text-center flex items-center justify-center gap-1.5 select-none shadow-inner">
                                <i data-lucide="clock" class="w-3.5 h-3.5 text-slate-300"></i> Status:
                                {{ $booking->order_status }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </main>

    <div id="ticketModal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" onclick="closeTicketModal()">
        </div>
        <div
            class="bg-white rounded-2xl w-full max-w-sm p-6 shadow-xl relative z-10 transform scale-95 transition-all duration-200 flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <div class="bg-blue-50 text-blue-600 p-2.5 rounded-xl">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-sm font-extrabold text-slate-900">E-Ticket Tersedia</h3>
                    <p class="text-[10px] text-slate-500 uppercase tracking-wide font-bold">Apa yang ingin Anda lakukan?
                    </p>
                </div>
            </div>

            <div class="flex flex-col gap-2.5 mt-2">
                <a href="{{ $booking->ticket_file_path ? route('documents.download', ['type' => 'eticket', 'id' => $booking->id]) : '#' }}"
                    target="_blank"
                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs py-3 rounded-xl text-center transition">
                    Lihat Langsung
                </a>
                <a href="{{ $booking->ticket_file_path ? route('documents.download', ['type' => 'eticket', 'id' => $booking->id]) : '#' }}"
                    download="E-Ticket-{{ $booking->booking_code }}.pdf"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-xl text-center transition shadow-sm">
                    Unduh PDF
                </a>
            </div>
        </div>
    </div>


    <script>
        lucide.createIcons();

        // LOGIKA TRANSISI DETEKSI SCROLL WINDOW UNTUK NAVBAR
        const navbar = document.getElementById('navbar');
        if (navbar) {
            window.addEventListener('scroll', () => {
                if (window.scrollY > 40) {
                    navbar.classList.add('nav-scrolled');
                } else {
                    navbar.classList.remove('nav-scrolled');
                }
            });
        }

        function openTicketModal() {
            const modal = document.getElementById('ticketModal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.transform').classList.remove('scale-95');
                modal.querySelector('.transform').classList.add('scale-100');
            }, 10);
        }

        function closeTicketModal() {
            const modal = document.getElementById('ticketModal');
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(() => { modal.classList.add('hidden'); }, 150);
        }
    </script>
</body>

</html>