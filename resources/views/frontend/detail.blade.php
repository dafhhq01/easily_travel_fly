<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Penerbangan — Easily Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FBFBFD] text-[#1D1D1F] antialiased">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#E8E8ED]">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-[#1D1D1F]">
                Easily<span class="text-blue-600">Travel.</span>
            </a>
            <div class="text-sm font-medium text-[#515154]">
                <a href="javascript:history.back()" class="hover:text-blue-600 transition">← Kembali ke Hasil
                    Pencarian</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">

        <div class="md:col-span-2 flex flex-col gap-6">

            <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                <h2 class="text-lg font-bold tracking-tight mb-4">Rincian Penerbangan</h2>

                <div class="flex items-center gap-3 mb-6 bg-[#F5F5F7] p-3 rounded-xl">
                    <div class="px-2.5 py-1 bg-blue-600 text-white rounded-md text-[10px] font-bold">
                        {{ $flight->flight_number }}
                    </div>
                    <span class="text-sm font-semibold">{{ $flight->airline->name }}</span>
                    <span class="text-xs text-[#86868B]">•</span>
                    <span class="text-xs text-[#86868B]">{{ $flight->class }}</span>
                </div>

                <div class="relative pl-6 border-l-2 border-gray-200 ml-3 flex flex-col gap-8">
                    <div class="relative">
                        <div class="w-3 h-3 bg-blue-600 rounded-full absolute -left-[31px] top-1"></div>
                        <span
                            class="block font-bold text-sm">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</span>
                        <span class="text-xs text-[#515154] font-medium">{{ $flight->departureAirport->airport_name }}
                            ({{ $flight->departureAirport->iata_code }})</span>
                    </div>
                    <div class="relative">
                        <div class="w-3 h-3 bg-gray-400 rounded-full absolute -left-[31px] top-1"></div>
                        <span
                            class="block font-bold text-sm">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</span>
                        <span class="text-xs text-[#515154] font-medium">{{ $flight->arrivalAirport->airport_name }}
                            ({{ $flight->arrivalAirport->iata_code }})</span>
                    </div>
                </div>
            </div>

            <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                <h2 class="text-lg font-bold tracking-tight mb-2">Opsi Tambahan (Add-ons)</h2>
                <p class="text-xs text-[#86868B] mb-6">Tingkatkan kenyamanan proteksi perjalanan jastip jaminan aman
                    kamu.</p>

                <div class="flex flex-col gap-4">
                    <label
                        class="flex items-start justify-between p-4 bg-[#FBFBFD] border border-[#E8E8ED] rounded-2xl cursor-pointer hover:border-blue-500 transition">
                        <div class="flex gap-3">
                            <input type="checkbox" id="insurance_checkbox" value="50000"
                                class="mt-1 w-4 h-4 text-blue-600 border-[#C2C2C7] rounded focus:ring-blue-500"
                                onchange="calculateTotal()">
                            <div>
                                <span class="block font-semibold text-sm">Full Travel Insurance Protection</span>
                                <span class="block text-xs text-[#86868B] mt-0.5 font-light">Kompensasi penuh untuk
                                    delay di atas 2 jam, bagasi hilang, atau pembatalan sepihak.</span>
                            </div>
                        </div>
                        <span class="text-xs font-bold text-blue-600 whitespace-nowrap">+ IDR 50.000</span>
                    </label>

                    <div class="p-4 bg-[#FBFBFD] border border-[#E8E8ED] rounded-2xl">
                        <span class="block font-semibold text-sm mb-1">Upgrade Kapasitas Bagasi</span>
                        <span class="block text-xs text-[#86868B] mb-3 font-light">Bawaan standar kabin 7kg. Tambah
                            kuota bagasi terdaftar di bawah ini:</span>

                        <select id="baggage_select"
                            class="w-full bg-white border border-[#E8E8ED] rounded-xl px-3 py-2 text-xs outline-none focus:border-blue-600"
                            onchange="calculateTotal()">
                            <option value="0">Tanpa Tambahan Bagasi (0 kg) — IDR 0</option>
                            <option value="120000">Extra Bagasi 5 kg — + IDR 120.000</option>
                            <option value="220000">Extra Bagasi 10 kg — + IDR 220.000</option>
                            <option value="400000">Extra Bagasi 20 kg — + IDR 400.000</option>
                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div>
            <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs sticky top-24">
                <h3 class="text-sm font-bold text-[#86868B] uppercase tracking-wider mb-4">Ringkasan Harga</h3>

                <div class="flex flex-col gap-3 text-xs border-b border-[#F5F5F7] pb-4 mb-4">
                    <div class="flex justify-between text-[#515154]">
                        <span>Tarif Dasar Penerbangan</span>
                        <span>IDR {{ number_format($flight->price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-[#515154]">
                        <span>Asuransi Perlindungan</span>
                        <span id="summary_insurance">IDR 0</span>
                    </div>
                    <div class="flex justify-between text-[#515154]">
                        <span>Bagasi Tambahan</span>
                        <span id="summary_baggage">IDR 0</span>
                    </div>
                </div>

                <div class="flex justify-between items-baseline mb-6">
                    <span class="text-xs font-semibold text-[#1D1D1F]">Total Bayar</span>
                    <span class="text-xl font-bold text-blue-600" id="grand_total_display">IDR
                        {{ number_format($flight->price, 0, ',', '.') }}</span>
                </div>

                <form action="{{ route('checkout.form') }}" method="GET">
                    <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                    <input type="hidden" name="total_passengers" value="{{ request('total_passengers', 1) }}">

                    <input type="hidden" name="insurance" id="hidden_insurance" value="0">
                    <input type="hidden" name="baggage_price" id="hidden_baggage_price" value="0">

                    <button type="submit"
                        class="w-full bg-blue-600 text-white font-semibold text-xs py-3.5 rounded-xl hover:bg-blue-700 transition tracking-wide shadow-sm shadow-blue-100">
                        Lanjut Isi Data Penumpang
                    </button>
                </form>
            </div>
        </div>

    </main>

    <script>
        const basePrice = {{ $flight->price }};
        // Tangkap jumlah penumpang dari query string URL browser lewat JavaScript
        const urlParams = new URLSearchParams(window.location.search);
        const totalPassengers = parseInt(urlParams.get('total_passengers')) || 1;

        function calculateTotal() {
            const insuranceChecked = document.getElementById('insurance_checkbox').checked;
            const insurancePrice = insuranceChecked ? (50000 * totalPassengers) : 0; // Asuransi dikali jumlah orang

            const baggagePrice = parseInt(document.getElementById('baggage_select').value);

            // Tarif dasar sekarang dikalikan dengan jumlah penumpang!
            const totalTicketPrice = basePrice * totalPassengers;
            const grandTotal = totalTicketPrice + insurancePrice + baggagePrice;

            // Update UI Ringkasan Samping
            document.getElementById('summary_insurance').innerText = 'IDR ' + insurancePrice.toLocaleString('id-ID');
            document.getElementById('summary_baggage').innerText = 'IDR ' + baggagePrice.toLocaleString('id-ID');
            document.getElementById('grand_total_display').innerText = 'IDR ' + grandTotal.toLocaleString('id-ID');

            // Update value hidden input untuk dilempar ke form checkout
            document.getElementById('hidden_insurance').value = insuranceChecked ? 1 : 0;
            document.getElementById('hidden_baggage_price').value = baggagePrice;
        }

        // Panggil sekali saat page load pertama kali
        calculateTotal();
    </script>

</body>

</html>