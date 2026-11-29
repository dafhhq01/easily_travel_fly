<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerbangan — Easily Travel Fly</title>
    <script src="https://cdn.tailwindcss.com"></script>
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

    <div class="relative z-10 max-w-7xl w-full mx-auto pt-20 md:pt-24 px-4 sm:px-6 lg:px-8 pb-12">
        <main class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start w-full">

            <div class="lg:col-span-2 flex flex-col gap-6">

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2">
                            <i data-lucide="plane-takeoff" class="w-4 h-4 text-red-500"></i>
                            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Penerbangan Pergi</h2>
                        </div>
                        <span
                            class="text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                            {{ \Carbon\Carbon::parse($flight->departure_time)->translatedFormat('l, d M Y') }}
                        </span>
                    </div>

                    <div class="flex items-center gap-3 mb-6 bg-slate-50 border border-slate-100/50 p-4 rounded-xl">
                        <span
                            class="bg-red-50 border border-red-100 text-red-500 font-extrabold font-mono text-[10px] px-2.5 py-1 rounded-md tracking-wider">{{ $flight->flight_number }}</span>
                        <div class="flex flex-col">
                            <span class="text-sm font-bold text-slate-900">{{ $flight->airline->name }}</span>
                            <span
                                class="text-[10px] text-slate-500 font-medium">{{ $flight->airplane_name ?? 'Pesawat Komersil' }}</span>
                        </div>
                        <span class="text-slate-300 text-xs ml-auto md:ml-0">•</span>
                        <span
                            class="bg-slate-200/60 border border-slate-200/40 text-slate-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ml-auto md:ml-0">{{ $flight->class }}</span>
                    </div>

                    <div class="relative pl-6 border-l-2 border-dashed border-slate-200 ml-3 flex flex-col gap-8">
                        <div class="relative">
                            <div
                                class="w-3.5 h-3.5 bg-white border-4 border-red-500 rounded-full absolute -left-[32px] top-0.5 shadow-xs">
                            </div>
                            <span
                                class="block font-extrabold text-slate-900 text-base tracking-tight">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</span>
                            <span
                                class="block text-xs font-bold text-black mt-0.5">{{ $flight->departureAirport->city_name }}
                                ({{ $flight->departureAirport->iata_code }})</span>
                            <span
                                class="block text-[11px] font-medium text-slate-400 mt-0.5">{{ $flight->departureAirport->airport_name }}</span>
                        </div>

                        <div class="relative">
                            <div
                                class="w-3.5 h-3.5 bg-white border-4 border-slate-400 rounded-full absolute -left-[32px] top-0.5 shadow-xs">
                            </div>
                            <span
                                class="block font-extrabold text-slate-900 text-base tracking-tight">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</span>
                            <span
                                class="block text-xs font-bold text-black mt-0.5">{{ $flight->arrivalAirport->city_name }}
                                ({{ $flight->arrivalAirport->iata_code }})</span>
                            <span
                                class="block text-[11px] font-medium text-slate-400 mt-0.5">{{ $flight->arrivalAirport->airport_name }}</span>
                        </div>
                    </div>
                </div>

                @if(isset($returnFlight) && $returnFlight != null)
                    <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                        <div class="flex flex-wrap items-center justify-between gap-2 mb-5 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2">
                                <i data-lucide="plane-landing" class="w-4 h-4 text-blue-500"></i>
                                <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Penerbangan Pulang</h2>
                            </div>
                            <span
                                class="text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1 rounded-full border border-slate-100">
                                {{ \Carbon\Carbon::parse($returnFlight->departure_time)->translatedFormat('l, d M Y') }}
                            </span>
                        </div>

                        <div class="flex items-center gap-3 mb-6 bg-slate-50 border border-slate-100/50 p-4 rounded-xl">
                            <span
                                class="bg-blue-50 border border-blue-100 text-blue-600 font-extrabold font-mono text-[10px] px-2.5 py-1 rounded-md tracking-wider">{{ $returnFlight->flight_number }}</span>
                            <div class="flex flex-col">
                                <span class="text-sm font-bold text-slate-900">{{ $returnFlight->airline->name }}</span>
                                <span
                                    class="text-[10px] text-slate-500 font-medium">{{ $returnFlight->airplane_name ?? 'Pesawat Komersil' }}</span>
                            </div>
                            <span class="text-slate-300 text-xs ml-auto md:ml-0">•</span>
                            <span
                                class="bg-slate-200/60 border border-slate-200/40 text-slate-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider ml-auto md:ml-0">{{ $returnFlight->class }}</span>
                        </div>

                        <div class="relative pl-6 border-l-2 border-dashed border-slate-200 ml-3 flex flex-col gap-8">
                            <div class="relative">
                                <div
                                    class="w-3.5 h-3.5 bg-white border-4 border-blue-500 rounded-full absolute -left-[32px] top-0.5 shadow-xs">
                                </div>
                                <span
                                    class="block font-extrabold text-slate-900 text-base tracking-tight">{{ \Carbon\Carbon::parse($returnFlight->departure_time)->format('H:i') }}</span>
                                <span
                                    class="block text-xs font-bold text-black mt-0.5">{{ $returnFlight->departureAirport->city_name }}
                                    ({{ $returnFlight->departureAirport->iata_code }})</span>
                                <span
                                    class="block text-[11px] font-medium text-slate-400 mt-0.5">{{ $returnFlight->departureAirport->airport_name }}</span>
                            </div>

                            <div class="relative">
                                <div
                                    class="w-3.5 h-3.5 bg-white border-4 border-slate-400 rounded-full absolute -left-[32px] top-0.5 shadow-xs">
                                </div>
                                <span
                                    class="block font-extrabold text-slate-900 text-base tracking-tight">{{ \Carbon\Carbon::parse($returnFlight->arrival_time)->format('H:i') }}</span>
                                <span
                                    class="block text-xs font-bold text-black mt-0.5">{{ $returnFlight->arrivalAirport->city_name }}
                                    ({{ $returnFlight->arrivalAirport->iata_code }})</span>
                                <span
                                    class="block text-[11px] font-medium text-slate-400 mt-0.5">{{ $returnFlight->arrivalAirport->airport_name }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-2 pb-1">
                        <i data-lucide="package-plus" class="w-4 h-4 text-slate-400"></i>
                        <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Opsi Tambahan (Add-ons)</h2>
                    </div>
                    <p class="text-xs text-slate-400 mb-5 pl-6">Tingkatkan proteksi dan kuota bagasi jaminan aman
                        perjalanan kamu.</p>

                    <div class="flex flex-col gap-4">
                        <label
                            class="flex items-start justify-between p-4 bg-slate-50/50 border border-slate-200/60 rounded-xl cursor-pointer hover:bg-white hover:border-slate-900 focus-within:border-slate-900 transition group/item">
                            <div class="flex gap-3">
                                <input type="checkbox" id="insurance_checkbox" value="1"
                                    class="mt-0.5 w-4 h-4 text-red-500 border-slate-300 rounded focus:ring-red-500 focus:ring-offset-0 cursor-pointer"
                                    onchange="calculateTotal()">
                                <div class="flex flex-col gap-0.5">
                                    <span
                                        class="block font-bold text-xs text-slate-900 group-hover/item:text-red-500 transition">Full
                                        Travel Insurance Protection</span>
                                    <span
                                        class="block text-[11px] text-slate-400 leading-relaxed font-medium">Kompensasi
                                        penuh untuk penundaan, bagasi hilang, atau pembatalan. (Berlaku untuk semua
                                        penumpang).</span>
                                </div>
                            </div>
                            <span
                                class="text-xs font-extrabold text-red-500 whitespace-nowrap bg-red-50 border border-red-100/50 px-2 py-0.5 rounded-md ml-4">+
                                IDR 75.000 / pax</span>
                        </label>

                        <label
                            class="flex items-start justify-between p-4 bg-slate-50/50 border border-slate-200/60 rounded-xl cursor-pointer hover:bg-white hover:border-slate-900 focus-within:border-slate-900 transition group/item">
                            <div class="flex gap-3">
                                <input type="checkbox" id="baggage_checkbox" value="1"
                                    class="mt-0.5 w-4 h-4 text-amber-500 border-slate-300 rounded focus:ring-amber-500 focus:ring-offset-0 cursor-pointer"
                                    onchange="calculateTotal()">
                                <div class="flex flex-col gap-0.5">
                                    <span
                                        class="block font-bold text-xs text-slate-900 group-hover/item:text-amber-500 transition">Extra
                                        Cabin & Baggage 5KG</span>
                                    <span class="block text-[11px] text-slate-400 leading-relaxed font-medium">Tambahan
                                        kuota bagasi ekstra 5 kilogram per orang. (Berlaku untuk semua
                                        penumpang).</span>
                                </div>
                            </div>
                            <span
                                class="text-xs font-extrabold text-amber-600 whitespace-nowrap bg-amber-50 border border-amber-100/50 px-2 py-0.5 rounded-md ml-4">+
                                IDR 150.000 / pax</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="lg:sticky lg:top-24">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                        <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Ringkasan Harga</h3>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-xl p-4 mb-5">
                        <div class="grid grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="block text-slate-400 font-semibold mb-1">Jadwal Pergi</span>
                                <span class="block font-bold text-slate-900">
                                    {{ \Carbon\Carbon::parse($flight->departure_time)->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            @if(isset($returnFlight) && $returnFlight)
                                <div>
                                    <span class="block text-slate-400 font-semibold mb-1">Jadwal Pulang</span>
                                    <span class="block font-bold text-slate-900">
                                        {{ \Carbon\Carbon::parse($returnFlight->departure_time)->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                            @endif

                            <div>
                                <span class="block text-slate-400 font-semibold mb-1">Durasi
                                    {{ isset($returnFlight) ? 'Pergi' : 'Estimasi' }}</span>
                                <span class="block font-bold text-slate-900">
                                    {{ $flight->estimated_duration['long'] ?? 'Terjadwal' }}
                                </span>
                            </div>
                            @if(isset($returnFlight) && $returnFlight)
                                <div>
                                    <span class="block text-slate-400 font-semibold mb-1">Durasi Pulang</span>
                                    <span class="block font-bold text-slate-900">
                                        {{ $returnFlight->estimated_duration['long'] ?? 'Terjadwal' }}
                                    </span>
                                </div>
                            @endif

                            <div>
                                <span class="block text-slate-400 font-semibold mb-1">Penumpang</span>
                                <span class="block font-bold text-slate-900">
                                    {{ ($tripData['adults'] ?? 1) + ($tripData['children'] ?? 0) + ($tripData['infants'] ?? 0) }}
                                    Org
                                </span>
                            </div>
                            <div>
                                <span class="block text-slate-400 font-semibold mb-1">Tipe Tiket</span>
                                <span class="block font-bold text-slate-900 uppercase">
                                    @if(($tripData['trip_type'] ?? '') == 'multi_city')
                                        Multi Kota (2 Rute)
                                    @elseif(isset($returnFlight) && $returnFlight)
                                        Pergi Pulang (PP)
                                    @else
                                        Sekali Jalan
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex flex-col gap-3 text-xs border-b border-slate-100 pb-4 mb-4 font-semibold text-slate-500">
                        <div class="flex justify-between">
                            <span>Tarif Tiket Pergi
                                ({{ ($tripData['adults'] ?? 1) + ($tripData['children'] ?? 0) }}x)</span>
                            <span class="text-slate-900 font-bold" id="summary_ticket_outbound">Memuat...</span>
                        </div>

                        @if(isset($returnFlight) && $returnFlight)
                            <div class="flex justify-between">
                                <span>Tarif Tiket Pulang
                                    ({{ ($tripData['adults'] ?? 1) + ($tripData['children'] ?? 0) }}x)</span>
                                <span class="text-slate-900 font-bold" id="summary_ticket_return">Memuat...</span>
                            </div>
                        @endif

                        <div class="flex justify-between mt-1">
                            <span id="label_insurance">Asuransi Perlindungan</span>
                            <span class="text-slate-900 font-bold" id="summary_insurance">IDR 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span id="label_baggage">Bagasi Tambahan</span>
                            <span class="text-slate-900 font-bold" id="summary_baggage">IDR 0</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-baseline mb-3">
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Bayar</span>
                        <span class="text-xl font-extrabold text-slate-900 tracking-tight" id="grand_total_display">
                            Memuat...
                        </span>
                    </div>

                    <p
                        class="mt-2 mb-5 text-[10px] text-emerald-700 bg-emerald-50 border border-emerald-100 rounded-lg px-3 py-2 leading-relaxed">
                        Total sudah termasuk seluruh biaya tambahan yang dipilih pada proses pemesanan.
                    </p>

                    <form action="{{ route('checkout.form') }}" method="GET">
                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                        <input type="hidden" name="return_flight_id" value="{{ isset($returnFlight) && $returnFlight ? $returnFlight->id : '' }}">
                        <input type="hidden" name="trip_type" value="{{ $tripData['trip_type'] ?? 'one_way' }}">
                        <input type="hidden" name="flight_class" value="{{ $tripData['flight_class'] ?? 'Economy' }}">
                        <input type="hidden" name="adults" value="{{ $tripData['adults'] ?? 1 }}">
                        <input type="hidden" name="children" value="{{ $tripData['children'] ?? 0 }}">
                        <input type="hidden" name="infants" value="{{ $tripData['infants'] ?? 0 }}">
                        <input type="hidden" name="total_passengers"
                            value="{{ ($tripData['adults'] ?? 1) + ($tripData['children'] ?? 0) + ($tripData['infants'] ?? 0) }}">
                        <input type="hidden" name="insurance" id="hidden_insurance" value="0">
                        <input type="hidden" name="baggage" id="hidden_baggage" value="0">

                        <button type="submit"
                            class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-3.5 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group">
                            <span>Lanjut Isi Data Penumpang</span>
                            <i data-lucide="arrow-right"
                                class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                        </button>
                    </form>
                </div>
            </div>

        </main>
    </div>

    <script>
        lucide.createIcons();

        const priceOutbound = {{ $flight->price }};
        const priceReturn = {{ isset($returnFlight) && $returnFlight ? $returnFlight->price : 0 }};

        const adults = parseInt('{{ $tripData["adults"] ?? 1 }}');
        const children = parseInt('{{ $tripData["children"] ?? 0 }}');
        const paidPassengers = adults + children;

        // Deteksi apakah ini tiket PP / Multi Kota (2 Rute)
        const hasSecondRoute = {{ isset($returnFlight) && $returnFlight ? 'true' : 'false' }};
        const tripType = '{{ $tripData["trip_type"] ?? "one_way" }}';
        const tripMultiplier = (hasSecondRoute || tripType === 'multi_city' || tripType === 'round_trip') ? 2 : 1;

        function calculateTotal() {
            const insuranceChecked = document.getElementById('insurance_checkbox') ? document.getElementById('insurance_checkbox').checked : false;
            const baggageChecked = document.getElementById('baggage_checkbox') ? document.getElementById('baggage_checkbox').checked : false;

            const totalOutbound = priceOutbound * paidPassengers;
            const totalReturn = priceReturn * paidPassengers;
            const totalTicketPrice = totalOutbound + totalReturn;

            // Hitung harga Addons (Harga Dasar * Jumlah Penumpang * Multiplier Rute)
            const insurancePrice = insuranceChecked ? (75000 * paidPassengers * tripMultiplier) : 0;
            const baggagePrice = baggageChecked ? (150000 * paidPassengers * tripMultiplier) : 0;

            const grandTotal = totalTicketPrice + insurancePrice + baggagePrice;

            // PERBAIKAN DI SINI: Gunakan tripMultiplier untuk mengecek jumlah rute
            const routeText = (tripMultiplier === 2) ? '2 Rute' : '1 Rute';
            const paxText = paidPassengers + ' Org';

            // Update Label Addon biar jelas
            if (document.getElementById('label_insurance')) {
                document.getElementById('label_insurance').innerText = 'Asuransi (' + paxText + ' x ' + routeText + ')';
            }
            if (document.getElementById('label_baggage')) {
                document.getElementById('label_baggage').innerText = 'Ekstra Bagasi (' + paxText + ' x ' + routeText + ')';
            }

            // Update Harga
            if (document.getElementById('summary_ticket_outbound')) {
                document.getElementById('summary_ticket_outbound').innerText = 'IDR ' + totalOutbound.toLocaleString('id-ID');
            }
            if (document.getElementById('summary_ticket_return')) {
                document.getElementById('summary_ticket_return').innerText = 'IDR ' + totalReturn.toLocaleString('id-ID');
            }
            if (document.getElementById('summary_insurance')) {
                document.getElementById('summary_insurance').innerText = 'IDR ' + insurancePrice.toLocaleString('id-ID');
            }
            if (document.getElementById('summary_baggage')) {
                document.getElementById('summary_baggage').innerText = 'IDR ' + baggagePrice.toLocaleString('id-ID');
            }
            if (document.getElementById('grand_total_display')) {
                document.getElementById('grand_total_display').innerText = 'IDR ' + grandTotal.toLocaleString('id-ID');
            }

            if (document.getElementById('hidden_insurance')) {
                document.getElementById('hidden_insurance').value = insuranceChecked ? 1 : 0;
            }
            if (document.getElementById('hidden_baggage')) {
                document.getElementById('hidden_baggage').value = baggageChecked ? 1 : 0;
            }
        }

        calculateTotal();
    </script>