<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya — Easily Travel</title>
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
            /* Slate 50 ultra clean */
        }

        /* State transisi navbar memutih padat saat di-scroll */
        .nav-scrolled {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
        }

        /* PERBAIKAN WARNA TEKS LOGO & UTAMA NAVBAR */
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

        .nav-scrolled .nav-search-btn:hover,
        .nav-scrolled .btn-masuk:hover,
        .nav-scrolled .btn-dashboard:hover {
            background: #0f172a !important;
            color: #ffffff !important;
            border-color: #0f172a !important;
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

    <div class="relative z-10 max-w-5xl w-full mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-12">

        <div
            class="bg-white border border-slate-100 p-5 md:p-6 rounded-2xl shadow-xs mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div
                    class="w-10 h-10 bg-slate-950 rounded-xl flex items-center justify-center text-white flex-shrink-0 mt-0.5">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                </div>
                <div>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Riwayat Pesanan Jastip</h1>
                    <p class="text-xs text-slate-400 font-medium mt-0.5">Pantau status validasi tiket penerbangan dan
                        kelola tagihan pembayaran Anda.</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="self-end sm:self-auto">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1.5 bg-red-50 border border-red-100/60 hover:bg-red-500 text-red-500 hover:text-white px-4 py-2 rounded-xl text-xs font-bold transition active:scale-95 cursor-pointer">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar Akun</span>
                </button>
            </form>
        </div>

        <div class="flex flex-col gap-4">
            @forelse($bookings as $booking)
                <div
                    class="bg-white border border-slate-100 rounded-2xl p-5 md:p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-6 transition duration-200 hover:border-slate-200">

                    <div class="flex-1 flex flex-col gap-3 w-full">
                        <div class="flex flex-wrap items-center gap-2">
                            <span
                                class="font-mono font-bold text-[11px] bg-slate-100 text-slate-700 border border-slate-200/40 px-2.5 py-0.5 rounded-md tracking-wider">
                                {{ $booking->booking_code }}
                            </span>
                            <span class="text-[11px] text-slate-400 font-bold tracking-wide flex items-center gap-1">
                                <i data-lucide="calendar" class="w-3 h-3"></i>
                                {{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d M Y, H:i') }}
                            </span>
                        </div>

                        <div>
                            <span
                                class="block font-extrabold text-base text-slate-900 tracking-tight">{{ $booking->flight->airline->name }}</span>
                            <div
                                class="text-xs text-slate-500 font-bold font-mono tracking-wide mt-0.5 flex items-center gap-1">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-red-500"></i>
                                {{ $booking->flight->departureAirport->city_name }}
                                ({{ $booking->flight->departureAirport->iata_code }})
                                <span class="text-slate-300 font-normal px-0.5">→</span>
                                {{ $booking->flight->arrivalAirport->city_name }}
                                ({{ $booking->flight->arrivalAirport->iata_code }})
                            </div>
                        </div>

                        <div
                            class="text-xs font-bold text-slate-400 uppercase tracking-wider flex items-center gap-1.5 pt-1">
                            <span>Total Invoice:</span>
                            <span class="text-slate-950 font-mono font-extrabold text-sm tracking-tight">IDR
                                {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div
                        class="flex flex-col items-end gap-3 w-full md:w-auto border-t md:border-t-0 border-slate-100 pt-4 md:pt-0">

                        <span class="px-3 py-1 rounded-full text-[9px] font-extrabold uppercase tracking-widest text-center whitespace-nowrap
                                        {{ $booking->order_status == 'Paid' || $booking->order_status == 'Processing' ? 'bg-emerald-50 text-emerald-600 border border-emerald-200/50' : '' }}
                                        {{ $booking->order_status == 'Pending Payment' ? 'bg-amber-50 text-amber-600 border border-amber-200/50' : '' }}
                                        {{ $booking->order_status == 'Ticket Uploaded' ? 'bg-purple-50 text-purple-600 border border-purple-200/50' : '' }}
                                        {{ $booking->order_status == 'Cancelled' ? 'bg-rose-50 text-rose-600 border border-rose-200/50' : '' }}
                                        {{ $booking->order_status == 'Completed' ? 'bg-slate-100 text-slate-600 border border-slate-200/50' : '' }}
                                    ">
                            @if($booking->order_status == 'Ticket Uploaded') Tiket Tersedia
                            @elseif($booking->order_status == 'Pending Payment') Menunggu Pembayaran
                            @elseif($booking->order_status == 'Paid') Berhasil Dibayar
                            @elseif($booking->order_status == 'Processing') Sedang Diproses
                            @elseif($booking->order_status == 'Cancelled') Dibatalkan
                            @elseif($booking->order_status == 'Completed') Selesai
                            @else {{ $booking->order_status }}
                            @endif
                        </span>

                        @if($booking->order_status == 'Pending Payment')
                            <a href="{{ route('checkout.review', $booking->id) }}"
                                class="w-full md:w-auto bg-red-500 hover:bg-red-600 text-white font-bold text-xs px-5 py-3 rounded-xl text-center transition tracking-wide shadow-sm flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i>
                                <span>Selesaikan Pembayaran</span>
                            </a>
                        @elseif($booking->order_status == 'Ticket Uploaded' && $booking->ticket_file_path)
                            <a href="{{ asset('storage/' . $booking->ticket_file_path) }}" target="_blank"
                                class="w-full md:w-auto bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs px-5 py-3 rounded-xl text-center transition tracking-wide shadow-sm flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="download" class="w-3.5 h-3.5"></i>
                                <span>Unduh E-Ticket (PDF)</span>
                            </a>
                        @elseif($booking->order_status == 'Cancelled')
                            <button disabled
                                class="w-full md:w-auto bg-slate-50 text-rose-400 border border-slate-200/60 font-bold text-xs px-5 py-3 rounded-xl text-center cursor-not-allowed">
                                <span>Tiket Tidak Berlaku</span>
                            </button>
                        @else
                            <button disabled
                                class="w-full md:w-auto bg-slate-50 text-slate-400 border border-slate-200/60 font-bold text-xs px-5 py-3 rounded-xl text-center cursor-not-allowed flex items-center justify-center gap-1.5">
                                <i data-lucide="loader" class="w-3.5 h-3.5 animate-spin text-slate-300"></i>
                                <span>Sedang Diproses...</span>
                            </button>
                        @endif
                    </div>

                </div>
            @empty
                <div
                    class="bg-white border border-slate-100 rounded-2xl p-12 text-center shadow-xs flex flex-col items-center justify-center gap-3">
                    <div
                        class="w-12 h-12 bg-red-50 rounded-xl border border-red-100 flex items-center justify-center text-red-500">
                        <i data-lucide="plane" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-900 tracking-tight">Belum Ada Riwayat Penerbangan</h3>
                    <p class="text-xs text-slate-400 font-medium max-w-xs mx-auto leading-relaxed">Anda belum pernah
                        melakukan transaksi pemesanan tiket jastip armada penerbangan apa pun.</p>
                    <a href="/"
                        class="bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-6 py-3 rounded-xl mt-3 transition active:scale-95 shadow-sm">
                        Cari Rute Tiket Sekarang
                    </a>
                </div>
            @endforelse
        </div>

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