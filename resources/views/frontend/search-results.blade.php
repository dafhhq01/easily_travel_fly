<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Pencarian Penerbangan — Easily Travel</title>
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
        <div class="max-w-6xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight text-[#1D1D1F]">
                Easily<span class="text-blue-600">Travel.</span>
            </a>
            <div class="text-sm font-medium text-[#515154]">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition">← Ubah Pencarian</a>
            </div>
        </div>
    </nav>

    <header class="bg-white border-b border-[#E8E8ED] py-6 px-6">
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-sm font-medium text-[#86868B]">
                    <span>{{ $departureAirport->city_name }} ({{ $departureAirport->iata_code }})</span>
                    <span>→</span>
                    <span>{{ $arrivalAirport->city_name }} ({{ $arrivalAirport->iata_code }})</span>
                </div>
                <h1 class="text-xl font-bold tracking-tight mt-1">
                    {{ \Carbon\Carbon::parse($departureDate)->translatedFormat('l, d F Y') }}
                </h1>
            </div>
            <div class="flex items-center gap-3 text-xs font-semibold text-[#515154]">
                <span class="bg-[#F5F5F7] px-3 py-1.5 rounded-full">{{ $totalPassengers }} Penumpang</span>
                <span
                    class="bg-blue-50 text-blue-600 px-3 py-1.5 rounded-full uppercase">{{ str_replace('_', ' ', $tripType) }}</span>
            </div>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12">

        @if($flights->isEmpty())
            <div class="text-center py-16 bg-white rounded-3xl border border-[#E8E8ED] px-6">
                <div class="w-16 h-16 bg-[#F5F5F7] rounded-full flex items-center justify-between mx-auto mb-4 text-xl">✈️
                </div>
                <h3 class="text-lg font-semibold text-[#1D1D1F]">Tidak Ada Jadwal Penerbangan</h3>
                <p class="text-sm text-[#86868B] max-w-sm mx-auto mt-2 font-light">
                    Maaf, katalog manual untuk rute dan tanggal ini belum di-input oleh admin. Hubungi tim CS kami jika
                    butuh bantuan jastip instan.
                </p>
                <a href="{{ route('home') }}"
                    class="inline-block bg-blue-600 text-white text-xs font-medium px-6 py-2.5 rounded-full mt-6 hover:bg-blue-700 transition">
                    Kembali ke Beranda
                </a>
            </div>
        @else
            <div class="flex flex-col gap-4">
                @foreach($flights as $flight)
                    <div
                        class="bg-white border border-[#E8E8ED] hover:border-blue-400 rounded-3xl p-6 transition duration-300 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">

                        <div class="flex items-center gap-4 min-w-[200px]">
                            <div
                                class="w-12 h-12 bg-[#F5F5F7] rounded-2xl flex items-center justify-center text-xs font-bold text-gray-400">
                                LOGO
                            </div>
                            <div>
                                <h4 class="font-semibold text-sm">{{ $flight->airline->name }}</h4>
                                <p class="text-xs text-[#86868B] mt-0.5">{{ $flight->flight_number ?? 'GA-123' }} •
                                    {{ $flight->class ?? 'Ekonomi' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-6 flex-1 justify-center md:justify-start">
                            <div class="text-center md:text-left">
                                <span
                                    class="block font-bold text-base">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</span>
                                <span class="text-xs text-[#86868B] uppercase">{{ $departureAirport->iata_code }}</span>
                            </div>

                            <div class="flex flex-col items-center flex-1 max-w-[120px]">
                                <span class="text-[10px] text-[#86868B] font-medium tracking-wide">Direct</span>
                                <div class="w-full h-[1px] bg-[#E8E8ED] my-1 relative">
                                    <div
                                        class="w-1.5 h-1.5 bg-blue-600 rounded-full absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2">
                                    </div>
                                </div>
                                <span class="text-[10px] text-[#86868B]">Estimasi 1j 30m</span>
                            </div>

                            <div class="text-center md:text-right">
                                <span
                                    class="block font-bold text-base">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</span>
                                <span class="text-xs text-[#86868B] uppercase">{{ $arrivalAirport->iata_code }}</span>
                            </div>
                        </div>

                        <div
                            class="flex items-center md:flex-col justify-between md:justify-center md:items-end gap-2 border-t md:border-t-0 border-[#F5F5F7] pt-4 md:pt-0">
                            <div>
                                <span class="text-xs text-[#86868B] block text-left md:text-right">Harga per orang</span>
                                <span class="text-lg font-bold text-blue-600">IDR
                                    {{ number_format($flight->price, 0, ',', '.') }}</span>
                            </div>
                            <a href="{{ route('flights.show', $flight->id) }}?total_passengers={{ $totalPassengers }}"
                                class="bg-[#1D1D1F] text-white text-xs font-semibold px-5 py-2.5 rounded-full hover:bg-black transition">
                                Pilih Tiket
                            </a>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </main>

</body>

</html>