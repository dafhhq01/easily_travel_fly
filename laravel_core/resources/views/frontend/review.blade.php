<x-layouts.public title="Review Pesanan Tiket — Easily Travel Fly">

    <!-- FIXED BACKGROUND IMAGE BANNER (Seragam penuh dengan modul pencarian & detail) -->
    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <!-- GLOBAL COMPONENT NAVBAR (Otomatis Transparan) -->
    <x-navbar />

    <!-- MAIN GRID LAYOUT CONTENT -->
    <div class="relative z-10 max-w-5xl w-full mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-12">
        <main class="flex flex-col gap-6 w-full">

            @php
                $paymentStatus = strtolower((string) $booking->payment_status);
                $orderStatus = strtolower((string) $booking->order_status);
                $isPaid = in_array($paymentStatus, ['paid', 'success', 'settlement'], true);
                $isPayable = in_array($paymentStatus, ['pending', 'pending payment', 'unpaid'], true)
                    && !in_array($orderStatus, ['cancelled', 'expired'], true);
                $hasTicketFile = ($orderStatus === 'ticket_uploaded' && !empty($booking->ticket_file_path));
            @endphp

            <!-- ALERT HEADER: BOOKING STATUS BAR -->
            <div
                class="bg-white border border-slate-100 p-5 md:p-6 rounded-2xl shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-3.5">
                    @if($isPaid)
                        <div
                            class="w-10 h-10 bg-emerald-50 rounded-xl border border-emerald-200/60 flex items-center justify-center text-emerald-600 flex-shrink-0 mt-0.5">
                            <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">
                                {{ $hasTicketFile ? 'E-Tiket Anda Sudah Terbit' : 'Pembayaran Berhasil Diterima' }}
                            </h1>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">
                                Kode Booking Anda: <span
                                    class="font-bold font-mono text-red-500 bg-red-50 border border-red-100/50 px-2 py-0.5 rounded ml-0.5 tracking-wider">{{ $booking->booking_code }}</span>.
                                {{ $hasTicketFile ? 'Silakan buka halaman detail pesanan di dashboard untuk mengunduh e-tiket Anda.' : 'Admin sedang memproses penerbitan e-tiket Anda.' }}
                            </p>
                        </div>
                    @elseif($isPayable)
                        <div
                            class="w-10 h-10 bg-amber-50 rounded-xl border border-amber-200/60 flex items-center justify-center text-amber-600 flex-shrink-0 mt-0.5">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Amankan Tiket Anda Sekarang</h1>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">
                                Kode Booking Anda: <span
                                    class="font-bold font-mono text-red-500 bg-red-50 border border-red-100/50 px-2 py-0.5 rounded ml-0.5 tracking-wider">{{ $booking->booking_code }}</span>.
                                Mohon tinjau ulang manifest data penumpang.
                            </p>
                        </div>
                    @else
                        <div
                            class="w-10 h-10 bg-slate-100 rounded-xl border border-slate-200 flex items-center justify-center text-slate-500 flex-shrink-0 mt-0.5">
                            <i data-lucide="x-circle" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h1 class="text-base font-extrabold text-slate-900 tracking-tight">Pembayaran Tidak Aktif</h1>
                            <p class="text-xs text-slate-400 font-medium mt-0.5">
                                Kode Booking Anda: <span
                                    class="font-bold font-mono text-red-500 bg-red-50 border border-red-100/50 px-2 py-0.5 rounded ml-0.5 tracking-wider">{{ $booking->booking_code }}</span>.
                                Transaksi ini sudah tidak dapat dibayar ulang.
                            </p>
                        </div>
                    @endif
                </div>
                <x-status-badge :status="$booking->payment_status" size="md"
                    class="uppercase tracking-wider text-center whitespace-nowrap self-start md:self-auto" />
            </div>

            <!-- TWO COLUMN DETAILED VIEW GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start w-full">

                <!-- LEFT HAND SIDE: DATA CONTENT LIST -->
                <div class="lg:col-span-2 flex flex-col gap-6">

                    <!-- CARD 1: FLIGHT TRACK OVERVIEW -->
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-xs">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-50">
                            <i data-lucide="plane" class="w-4 h-4 text-red-500"></i>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Informasi Penerbangan</h2>
                        </div>

                        <div
                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-50 pb-4 mb-5">
                            <div>
                                <span
                                    class="block font-extrabold text-base text-slate-900 tracking-tight">{{ $booking->flight->airline->name }}</span>
                                <p class="text-xs text-slate-400 font-semibold mt-0.5 flex items-center gap-1.5">
                                    <span>{{ $booking->flight->flight_number }}</span>
                                    <span class="w-1 h-1 rounded-full bg-slate-200"></span>
                                    <span
                                        class="text-red-500 font-bold bg-red-50 px-1.5 py-0.5 rounded text-[10px]">{{ $booking->flight->class }}</span>
                                </p>
                            </div>
                            <span
                                class="text-[9px] font-bold uppercase tracking-wider bg-slate-50 border border-slate-200 text-slate-500 px-3 py-1.5 rounded-full self-start sm:self-auto">
                                @if($booking->trip_type === 'multi_city')
                                    Multi-City
                                @elseif($booking->trip_type === 'round_trip')
                                    Round Trip
                                @else
                                    One Way
                                @endif
                            </span>
                        </div>

                        @if($booking->trip_type === 'multi_city')
                            <span
                                class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-2">Rute 1</span>
                        @endif

                        <div class="grid grid-cols-3 items-center text-left">
                            <div>
                                <span
                                    class="block font-extrabold text-slate-950 text-lg font-mono tracking-tight">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}</span>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-wide mt-0.5 block">
                                    {{ $booking->flight->departureAirport->city_name }}
                                    ({{ $booking->flight->departureAirport->iata_code }})
                                </span>
                            </div>
                            <div class="flex flex-col items-center px-2">
                                <span
                                    class="text-[9px] text-slate-400 font-bold tracking-widest uppercase">Langsung</span>
                                <div class="w-full h-[2px] bg-slate-100 my-1.5 relative">
                                    <div
                                        class="w-2 h-2 bg-red-500 border-2 border-white rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                    </div>
                                </div>
                            </div>
                            <div class="text-right">
                                <span
                                    class="block font-extrabold text-slate-950 text-lg font-mono tracking-tight">{{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}</span>
                                <span class="text-xs font-bold text-slate-400 uppercase tracking-wide mt-0.5 block">
                                    {{ $booking->flight->arrivalAirport->city_name }}
                                    ({{ $booking->flight->arrivalAirport->iata_code }})
                                </span>
                            </div>
                        </div>

                        @if($booking->return_flight_id && $booking->returnFlight)
                            <div class="mt-5 pt-5 border-t border-slate-100">
                                <div class="flex items-center justify-between gap-2 mb-3">
                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-blue-600 uppercase tracking-wider block">{{ $booking->trip_type === 'multi_city' ? 'Rute 2' : 'Pulang' }}</span>
                                        <span class="text-xs font-bold text-slate-800">{{ $booking->returnFlight->airline->name }}
                                            • {{ $booking->returnFlight->flight_number }}</span>
                                    </div>
                                    <span class="text-[10px] font-bold text-slate-400">{{ $booking->returnFlight->class }}</span>
                                </div>
                                <div class="grid grid-cols-3 items-center text-left">
                                    <div>
                                        <span
                                            class="block font-extrabold text-slate-950 text-lg font-mono tracking-tight">{{ \Carbon\Carbon::parse($booking->returnFlight->departure_time)->format('H:i') }}</span>
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide mt-0.5 block">
                                            {{ $booking->returnFlight->departureAirport->city_name }}
                                            ({{ $booking->returnFlight->departureAirport->iata_code }})
                                        </span>
                                    </div>
                                    <div class="flex flex-col items-center px-2">
                                        <span
                                            class="text-[9px] text-slate-400 font-bold tracking-widest uppercase">Langsung</span>
                                        <div class="w-full h-[2px] bg-slate-100 my-1.5 relative">
                                            <div
                                                class="w-2 h-2 bg-blue-500 border-2 border-white rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <span
                                            class="block font-extrabold text-slate-950 text-lg font-mono tracking-tight">{{ \Carbon\Carbon::parse($booking->returnFlight->arrival_time)->format('H:i') }}</span>
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wide mt-0.5 block">
                                            {{ $booking->returnFlight->arrivalAirport->city_name }}
                                            ({{ $booking->returnFlight->arrivalAirport->iata_code }})
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- CARD 2: MANIFEST PASSENGER PROFILE CORES -->
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-xs">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-50">
                            <i data-lucide="users" class="w-4 h-4 text-slate-400"></i>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Manifest Penumpang</h2>
                        </div>

                        <div class="flex flex-col gap-4">
                            @foreach($booking->passengers as $index => $passenger)
                                <div
                                    class="flex items-start gap-4 p-4 bg-slate-50 border border-slate-100/50 rounded-xl text-xs font-semibold text-slate-600">
                                    <div
                                        class="w-7 h-7 bg-white border border-slate-200 text-slate-400 font-extrabold rounded-full flex items-center justify-center flex-shrink-0">
                                        {{ $index + 1 }}
                                    </div>
                                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-y-3 gap-x-4">
                                        <div>
                                            <span
                                                class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider mb-0.5">Nama
                                                Lengkap</span>
                                            <span
                                                class="font-bold text-slate-900 text-sm tracking-tight">{{ $passenger->full_name }}</span>
                                        </div>
                                        <div>
                                            <span class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider mb-0.5">
                                                Nomor Identitas{{ $passenger->id_type ? ' (' . strtoupper($passenger->id_type) . ')' : '' }}
                                            </span>
                                            <span class="font-bold font-mono tracking-wider text-slate-900">{{ $passenger->ktp_number }}</span>
                                        </div>
                                        <div>
                                            <span
                                                class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider mb-0.5">Tanggal
                                                Lahir</span>
                                            <span
                                                class="text-slate-800 font-medium">{{ \Carbon\Carbon::parse($passenger->dob)->translatedFormat('d F Y') }}</span>
                                        </div>
                                        <div>
                                            <span
                                                class="text-[10px] font-bold text-slate-400 block uppercase tracking-wider mb-0.5">Kewarganegaraan</span>
                                            <span class="text-slate-800 font-medium">{{ $passenger->nationality }}</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>

                <!-- RIGHT HAND SIDE: STICKY INVOICE AND ACTION CTA -->
                <div class="lg:sticky lg:top-24">
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-50">
                            <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i>
                            <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Total Pembayaran</h3>
                        </div>

                        <div class="flex justify-between items-baseline mb-6 border-b border-slate-50 pb-4">
                            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tagihan</span>
                            <span class="text-xl font-extrabold text-slate-950 font-mono tracking-tight">
                                IDR {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="w-full">
                            @if($isPayable)
                                <button type="button" id="pay-button"
                                    class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-4 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group">
                                    <i data-lucide="credit-card" class="w-4 h-4"></i>
                                    @if(config('services.payment_gateway') === 'doku')
                                        <span>Bayar via DOKU Sekarang</span>
                                    @else
                                        <span>Bayar via Midtrans Sekarang</span>
                                    @endif
                                </button>
                            @elseif($isPaid)
                                <div class="flex flex-col gap-2.5">
                                    <div
                                        class="w-full bg-emerald-50 border border-emerald-200/70 text-emerald-700 font-bold text-xs py-3.5 px-3 rounded-xl text-center flex items-center justify-center gap-1.5">
                                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                        <span>{{ $hasTicketFile ? 'Lunas — E-Tiket Siap' : 'Lunas — Menunggu E-Tiket' }}</span>
                                    </div>
                                    <a href="{{ route('dashboard') }}"
                                        class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-3.5 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2">
                                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                                        <span>{{ $hasTicketFile ? 'Unduh E-Tiket di Dashboard' : 'Lihat Pesanan di Dashboard' }}</span>
                                    </a>
                                </div>
                            @else
                                <a href="{{ route('dashboard') }}"
                                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs py-3.5 rounded-xl transition flex items-center justify-center gap-2">
                                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                                    <span>Kembali ke Dashboard</span>
                                </a>
                            @endif

                            {{-- <button type="button" id="wa-pay-button"
                                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs py-4 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group">
                                <i data-lucide="message-square" class="w-4 h-4"></i>
                                <span>Konfirmasi & Bayar via WhatsApp</span>
                            </button> --}}

                        </div>   

                        <p class="text-[10px] text-center text-slate-400 font-medium leading-relaxed mt-4 px-1">
                            Sistem tiket Easily Travel Fly menjamin enkripsi data end-to-end aman. Tiket otomatis
                            terbit setelah pembayaran tervalidasi {{ config('services.payment_gateway') === 'doku' ? 'DOKU' : 'Midtrans' }}.
                        </p>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <div id="closePaymentModal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <!-- Backdrop Blur Overlay -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" onclick="closeCancelModal()">
        </div>

        <!-- Modal Card Structure -->
        <div
            class="bg-white border border-slate-100 rounded-2xl w-full max-w-md p-6 shadow-xl relative z-10 transform scale-95 transition-all duration-200 flex flex-col gap-4">
            <div class="flex items-start gap-3.5">
                <div class="bg-amber-50 border border-amber-100 text-amber-500 p-2.5 rounded-xl flex-shrink-0">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Transaksi Belum Selesai</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Anda menutup halaman pembayaran sebelum menyelesaikan transaksi. Jangan khawatir, pesanan Anda
                        tetap tersimpan dan dapat dibayar melalui menu <span
                            class="font-bold text-slate-700">Dashboard</span> sebelum batas waktu <span
                            class="font-bold text-slate-700">30 menit</span> berakhir.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 mt-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeCancelModal()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Tutup Peringatan
                </button>
                <a href="{{ route('dashboard') }}"
                    class="bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition active:scale-95 cursor-pointer flex items-center gap-1">
                    <span>Ke Dashboard</span>
                </a>
            </div>
        </div>
    </div>

    @if(config('services.payment_gateway') === 'doku')
        {{-- DOKU Checkout --}}
        <script type="text/javascript"
            src="{{ config('services.doku.env') === 'production' ? 'https://jokul.doku.com/jokul-checkout-js/v1/jokul-checkout-1.0.0.js' : 'https://sandbox.doku.com/jokul-checkout-js/v1/jokul-checkout-1.0.0.js' }}"></script>
    @else
        {{-- Midtrans Snap --}}
        <script type="text/javascript"
            src="{{ config('services.midtrans.is_production', false) ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    @endif

    <script type="text/javascript">
        lucide.createIcons();

        // RUNTIME TRANSISI NAVBAR MEMUTIH SAAT SCROLL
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

        @if(config('services.payment_gateway') === 'doku')
            // --- DOKU CHECKOUT ---
            const payButton = document.getElementById('pay-button');

            if (payButton) {
                payButton.addEventListener('click', function () {
                    payButton.innerHTML = `<i data-lucide="loader" class="w-4 h-4 animate-spin"></i> Memuat Pembayaran...`;
                    lucide.createIcons();
                    payButton.disabled = true;

                    fetch("{{ route('checkout.payment.token', $booking->id) }}")
                        .then(response => response.json())
                        .then(data => {
                            payButton.innerHTML = `<i data-lucide="credit-card" class="w-4 h-4"></i> <span>Bayar via DOKU Sekarang</span>`;
                            lucide.createIcons();
                            payButton.disabled = false;

                            if (data.payment_url) {
                                if (typeof loadJokulCheckout === 'function') {
                                    loadJokulCheckout(data.payment_url);
                                } else {
                                    window.location.href = data.payment_url;
                                }
                            } else {
                                alert('Gagal mengambil URL pembayaran: ' + (data.error || 'Terjadi kesalahan.'));
                            }
                        })
                        .catch(error => {
                            alert('Terjadi kesalahan koneksi sistem.');
                            payButton.innerHTML = `<i data-lucide="credit-card" class="w-4 h-4"></i> <span>Bayar via DOKU Sekarang</span>`;
                            lucide.createIcons();
                            payButton.disabled = false;
                        });
                });
            }
        @else
            // --- MIDTRANS ---
            const payButton = document.getElementById('pay-button');

            if (payButton) {
                payButton.addEventListener('click', function () {
                    payButton.innerHTML = `<i data-lucide="loader" class="w-4 h-4 animate-spin"></i> Memuat Pembayaran...`;
                    lucide.createIcons();
                    payButton.disabled = true;

                    fetch("{{ route('checkout.payment.token', $booking->id) }}")
                        .then(response => response.json())
                        .then(data => {
                            // Reset Button State
                            payButton.innerHTML = `<i data-lucide="credit-card" class="w-4 h-4"></i> <span>Bayar via Midtrans Sekarang</span>`;
                            lucide.createIcons();
                            payButton.disabled = false;

                            if (data.token) {
                                if (typeof window.snap === 'undefined') {
                                    alert('Layanan pembayaran Midtrans gagal dimuat. Mohon muat ulang halaman atau nonaktifkan pemblokir script.');
                                    return;
                                }
                                window.snap.pay(data.token, {
                                    onSuccess: function (result) {
                                        alert("Pembayaran sukses! Tiket Anda segera diproses.");
                                        window.location.href = "{{ route('dashboard') }}";
                                    },
                                    onPending: function (result) {
                                        alert("Menunggu pembayaran Anda.");
                                        window.location.href = "{{ route('dashboard') }}";
                                    },
                                    onError: function (result) {
                                        alert("Pembayaran gagal, mohon coba kembali.");
                                    },
                                    onClose: function () {
                                        openCancelModal();
                                    }
                                });
                            } else {
                                alert('Gagal mengambil token pembayaran: ' + (data.error || data.message || 'Terjadi kesalahan.'));
                            }
                        })
                        .catch(error => {
                            alert('Terjadi kesalahan koneksi sistem.');
                            payButton.innerHTML = `<i data-lucide="credit-card" class="w-4 h-4"></i> <span>Bayar via Midtrans Sekarang</span>`;
                            lucide.createIcons();
                            payButton.disabled = false;
                        });
                });
            }
        @endif


        // =========================================================================
        // [OPSI 2: WHATSAPP PAY INTEGRATION - AKTIF SEMENTARA]
        // =========================================================================
        // const waButton = document.getElementById('wa-pay-button');
        // if (waButton) {
        //     waButton.addEventListener('click', function () {
        //         // Ambil nomor WA dari env atau gunakan default jika belum diatur
        //         const adminPhone = "{{ config('services.admin_wa_number', '628976464775') }}";
                
        //         // Format tanggal keberangkatan agar rapi
        //         const deptDate = "{{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d M Y, H:i') }}";
                
        //         // Rakit pesan otomatis yang rapi dan mudah dibaca oleh Admin
        //         let message = `*HALO ADMIN EASILY TRAVEL FLY* \n\n`;
        //         message += `Saya ingin melakukan pembayaran untuk pesanan tiket dengan detail berikut:\n\n`;
        //         message += ` *Kode Booking:* ${ "{{ $booking->booking_code }}" }\n`;
        //         message += ` *Rute:* ${ "{{ $booking->flight->departureAirport->city_name }}" } (${ "{{ $booking->flight->departureAirport->iata_code }}" }) ➔ ${ "{{ $booking->flight->arrivalAirport->city_name }}" } (${ "{{ $booking->flight->arrivalAirport->iata_code }}" })\n`;
        //         message += ` *Keberangkatan:* ${deptDate}\n`;
        //         message += ` *Jumlah Penumpang:* ${ "{{ $booking->passengers->count() }}" } Orang\n`;
        //         message += ` *Total Tagihan:* *IDR ${ "{{ number_format($booking->total_price, 0, ',', '.') }}" }*\n\n`;
        //         message += `Mohon informasi nomor rekening / e-wallet untuk proses transfer pembayaran. Terima kasih!`;

        //         // Buka WhatsApp di tab/aplikasi baru
        //         const waUrl = `https://wa.me/${adminPhone}?text=${encodeURIComponent(message)}`;
        //         window.open(waUrl, '_blank');
                
        //         // Peringatkan user untuk mengecek dashboard
        //         setTimeout(() => {
        //             alert("Pesan telah diarahkan ke WhatsApp Admin. Setelah melakukan pembayaran, status pesanan Anda akan diperbarui oleh Admin dan dapat dicek pada menu Dashboard.");
        //             window.location.href = "{{ route('dashboard') }}";
        //         }, 1000);
        //     });
        // }


        // FUNGSI KONTROL CUSTOM MODAL MIDTRANS CLOSE WARNING
        let cancelModalTrigger = null;
        let cancelModalEscHandler = null;

        function removeCancelModalEscHandler() {
            if (cancelModalEscHandler) {
                document.removeEventListener('keydown', cancelModalEscHandler);
                cancelModalEscHandler = null;
            }
        }

        function openCancelModal() {
            const modal = document.getElementById('closePaymentModal');
            if (!modal) return;
            cancelModalTrigger = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.transform').classList.remove('scale-95');
                modal.querySelector('.transform').classList.add('scale-100');
                const closeBtn = modal.querySelector('button[type="button"]');
                if (closeBtn) closeBtn.focus();
            }, 10);

            removeCancelModalEscHandler();
            cancelModalEscHandler = (e) => {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    closeCancelModal();
                }
            };
            document.addEventListener('keydown', cancelModalEscHandler);
        }

        function closeCancelModal() {
            const modal = document.getElementById('closePaymentModal');
            if (!modal || modal.classList.contains('hidden')) return;

            removeCancelModalEscHandler();
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                // Kembalikan fokus ke tombol pemicu
                if (cancelModalTrigger && typeof cancelModalTrigger.focus === 'function') {
                    cancelModalTrigger.focus();
                }
                cancelModalTrigger = null;
            }, 150);
        }
    </script>

</x-layouts.public>