<x-layouts.public title="Detail Pesanan — Easily Travel Fly">

    <div class="absolute top-0 left-0 w-full h-60 z-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1436491865332-7a61a109cc05?auto=format&fit=crop&w=1800&q=80"
            alt="Flight Banner" class="w-full h-full object-cover object-center select-none pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-b from-black/50 via-slate-950/20 to-transparent"></div>
    </div>

    <x-navbar />

    <main class="max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-20 md:pt-24 pb-12 flex flex-col gap-6 relative z-10">

        @php
            $paymentStatus = strtolower((string) $booking->payment_status);
            $orderStatus = strtolower((string) $booking->order_status);
            $isPaid = in_array($paymentStatus, ['paid', 'success', 'settlement'], true);
            $isPayable = in_array($paymentStatus, ['pending', 'pending payment', 'unpaid'], true)
                && !in_array($orderStatus, ['cancelled', 'expired'], true);
            $hasTicketFile = ($orderStatus === 'ticket_uploaded' && !empty($booking->ticket_file_path));
            $paymentLabel = match ($paymentStatus) {
                'paid', 'success', 'settlement' => 'Lunas',
                'pending', 'pending payment', 'unpaid' => 'Menunggu Pembayaran',
                'expired' => 'Kedaluwarsa',
                'failed', 'deny' => 'Gagal',
                'cancelled', 'cancel' => 'Dibatalkan',
                'refunded' => 'Dikembalikan',
                default => ucfirst(str_replace('_', ' ', $paymentStatus ?: $orderStatus)),
            };
        @endphp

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
            <div class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$booking->payment_status" size="md"
                    class="uppercase tracking-wider whitespace-nowrap" />
                <span
                    class="font-mono font-bold text-xs bg-slate-50 border border-slate-200 px-3.5 py-1.5 rounded-xl text-slate-700 tracking-wider shadow-xs">
                    #{{ $booking->booking_code }}
                </span>
            </div>
        </div>

        @if($hasTicketFile)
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
                        {{ $isPaid ? 'Pembayaran berhasil dikonfirmasi.' : 'E-Ticket telah diunggah oleh admin.' }}
                        Silakan klik tombol "Kelola E-Ticket" di kolom kanan untuk melihat atau mengunduh PDF tiket Anda.
                    </p>
                </div>
            </div>
        @elseif($isPaid)
            <div
                class="bg-emerald-50 border border-emerald-200/60 rounded-2xl p-4 shadow-xs flex items-center gap-4">
                <div
                    class="w-10 h-10 bg-emerald-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-xs md:text-sm font-extrabold text-emerald-900 tracking-tight">Pembayaran Berhasil
                        Diterima</h3>
                    <p class="text-[11px] md:text-xs text-emerald-700 font-medium mt-0.5 leading-relaxed">
                        Terima kasih, pesanan Anda sudah lunas dan sedang diproses admin untuk penerbitan e-tiket.
                    </p>
                </div>
            </div>
        @elseif(!$isPayable)
            <div
                class="bg-slate-50 border border-slate-200 rounded-2xl p-4 shadow-xs flex items-center gap-4">
                <div
                    class="w-10 h-10 bg-slate-200 text-slate-600 rounded-xl flex items-center justify-center flex-shrink-0">
                    <i data-lucide="x-circle" class="w-5 h-5"></i>
                </div>
                <div>
                    <h3 class="text-xs md:text-sm font-extrabold text-slate-800 tracking-tight">Pesanan {{ $paymentLabel }}</h3>
                    <p class="text-[11px] md:text-xs text-slate-500 font-medium mt-0.5 leading-relaxed">
                        Transaksi ini sudah tidak aktif untuk pembayaran. Silakan buat pencarian baru jika masih membutuhkan tiket.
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
                                class="text-[9px] bg-red-500 text-white font-extrabold px-1.5 py-0.5 rounded uppercase tracking-wider">{{ $booking->trip_type === 'multi_city' ? 'Rute 1' : 'Pergi' }}</span>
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
                                    class="text-[9px] bg-blue-600 text-white font-extrabold px-1.5 py-0.5 rounded uppercase tracking-wider">{{ $booking->trip_type === 'multi_city' ? 'Rute 2' : 'Pulang' }}</span>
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
                                <span class="text-[9px] font-bold text-slate-400 block uppercase">{{ $booking->trip_type === 'multi_city' ? 'Jadwal Rute 2' : 'Jadwal Kepulangan' }}</span>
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
                            <span>{{ $booking->trip_type === 'multi_city' ? 'Tiket Rute 1' : 'Tiket Pergi' }}</span>
                            <span class="text-slate-900 font-bold">IDR
                                {{ number_format($booking->flight->price * count($booking->passengers), 0, ',', '.') }}</span>
                        </div>

                        @if($booking->return_flight_id && $booking->returnFlight)
                            <div class="flex justify-between pt-1">
                                <span>{{ $booking->trip_type === 'multi_city' ? 'Tiket Rute 2' : 'Tiket Pulang' }}</span>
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
                                    {{ in_array($booking->trip_type, ['round_trip', 'multi_city']) ? '2 Perjalanan' : '1 Perjalanan' }}</span>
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
                                    {{ in_array($booking->trip_type, ['round_trip', 'multi_city']) ? '2 Perjalanan' : '1 Perjalanan' }}</span>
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

                    <div class="mt-5 pt-4 border-t border-slate-100 flex flex-col gap-2">
                        @if($hasTicketFile)
                            <button type="button" onclick="openTicketModal()"
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-xl text-center transition tracking-wide shadow-xs flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="file-check-2" class="w-3.5 h-3.5"></i> <span>Kelola E-Ticket</span>
                            </button>
                        @endif

                        @if($isPayable)
                            <a href="{{ route('checkout.review', $booking->id) }}"
                                class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs py-3 rounded-xl text-center transition tracking-wide shadow-xs flex items-center justify-center gap-1.5 active:scale-95 cursor-pointer">
                                <i data-lucide="credit-card" class="w-3.5 h-3.5"></i> <span>Selesaikan Pembayaran</span>
                            </a>
                        @elseif($isPaid && !$hasTicketFile)
                            <div
                                class="w-full bg-emerald-50 text-emerald-700 border border-emerald-200/70 font-bold text-xs py-3 rounded-xl text-center flex items-center justify-center gap-1.5 select-none">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                <span>Lunas — Menunggu E-Tiket</span>
                            </div>
                        @elseif(!$isPaid && !$hasTicketFile)
                            <div
                                class="w-full bg-slate-50 text-slate-500 border border-slate-200/60 font-bold text-xs py-3 rounded-xl text-center flex items-center justify-center gap-1.5 select-none shadow-inner">
                                <i data-lucide="x-circle" class="w-3.5 h-3.5 text-slate-400"></i>
                                <span>Status: {{ $paymentLabel }}</span>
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
                <a href="{{ $booking->ticket_file_path ? route('documents.download', ['type' => 'eticket', 'id' => $booking->id, 'inline' => 1]) : '#' }}"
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

        let ticketModalTrigger = null;
        let ticketModalEscHandler = null;

        function openTicketModal() {
            const modal = document.getElementById('ticketModal');
            if (!modal) return;
            ticketModalTrigger = document.activeElement instanceof HTMLElement ? document.activeElement : null;
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('.transform').classList.remove('scale-95');
                modal.querySelector('.transform').classList.add('scale-100');
                const firstLink = modal.querySelector('a, button');
                if (firstLink) firstLink.focus();
            }, 10);

            if (ticketModalEscHandler) document.removeEventListener('keydown', ticketModalEscHandler);
            ticketModalEscHandler = (e) => {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    closeTicketModal();
                }
            };
            document.addEventListener('keydown', ticketModalEscHandler);
        }

        function closeTicketModal() {
            const modal = document.getElementById('ticketModal');
            if (!modal || modal.classList.contains('hidden')) return;
            if (ticketModalEscHandler) {
                document.removeEventListener('keydown', ticketModalEscHandler);
                ticketModalEscHandler = null;
            }
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
                if (ticketModalTrigger && typeof ticketModalTrigger.focus === 'function') {
                    ticketModalTrigger.focus();
                }
                ticketModalTrigger = null;
            }, 150);
        }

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
    </script>
</x-layouts.public>