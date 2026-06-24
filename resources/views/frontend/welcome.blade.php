<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Easily Travel — Jastip Tiket Pesawat Premium</title>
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
            <div class="flex items-center gap-6 text-sm font-medium text-[#515154]">
                <a href="#" class="hover:text-blue-600 transition">Cek Pesanan</a>
                <a href="#" class="hover:text-blue-600 transition">Bantuan</a>
                @auth
                    <a href="{{ route('dashboard') }}"
                        class="bg-[#1D1D1F] text-white px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-black transition">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-blue-600 transition">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="bg-blue-600 text-white px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-blue-700 transition">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <header class="max-w-4xl mx-auto text-center pt-16 pb-12 px-6">
        <span
            class="text-xs font-bold uppercase tracking-widest text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Exclusive
            Travel Fair</span>
        <h1 class="text-4xl md:text-5xl font-bold tracking-tight text-[#1D1D1F] mt-4 mb-6 leading-tight">
            Terbang Lebih Berkelas.< <br class="hidden md:block"> Nikmati Harga Jastip Terbaik.
        </h1>
        <p class="text-lg text-[#86868B] max-w-xl mx-auto font-light">
            Platform katalog tiket pesawat manual dengan penawaran harga terbaik, proteksi penuh, dan transparansi tanpa
            biaya tersembunyi.
        </p>
    </header>

    <main class="max-w-5xl mx-auto px-6 mb-24">
        <div class="bg-white rounded-3xl p-6 md:p-8 shadow-sm border border-[#E8E8ED]">
            <form action="{{ route('flights.search') }}" method="GET">

                <div class="flex items-center gap-4 mb-6 border-b border-[#F5F5F7] pb-4">
                    <label class="flex items-center gap-2 cursor-pointer text-sm font-medium">
                        <input type="radio" name="trip_type" value="one_way" checked
                            class="w-4 h-4 text-blue-600 border-[#C2C2C7] focus:ring-blue-500">
                        Satu Arah
                    </label>
                    <label
                        class="flex items-center gap-2 cursor-pointer text-sm font-medium text-[#86868B] hover:text-[#1D1D1F] transition">
                        <input type="radio" name="trip_type" value="round_trip"
                            class="w-4 h-4 text-blue-600 border-[#C2C2C7] focus:ring-blue-500">
                        Pulang Pergi
                    </label>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-[#86868B] uppercase tracking-wider">Dari (Asal)</label>
                        <select name="departure_airport_id" required
                            class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none appearance-none">
                            <option value="">Pilih Bandara Asal</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->city_name }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-[#86868B] uppercase tracking-wider">Ke (Tujuan)</label>
                        <select name="arrival_airport_id" required
                            class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none appearance-none">
                            <option value="">Pilih Bandara Tujuan</option>
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->city_name }} ({{ $airport->iata_code }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-[#86868B] uppercase tracking-wider">Pergi</label>
                        <input type="date" name="departure_date" required min="{{ date('Y-m-d') }}"
                            class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-xs font-semibold text-[#86868B] uppercase tracking-wider">Penumpang</label>
                        <select name="total_passengers"
                            class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-3 text-sm focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none appearance-none">
                            <option value="1">1 Penumpang</option>
                            <option value="2">2 Penumpang</option>
                            <option value="3">3 Penumpang</option>
                            <option value="4">4 Penumpang</option>
                        </select>
                    </div>

                </div>

                <div class="mt-6 flex justify-end">
                    <button type="submit"
                        class="w-full md:w-auto bg-blue-600 text-white font-medium text-sm px-8 py-3 rounded-xl hover:bg-blue-700 transition shadow-sm shadow-blue-200">
                        Cari Penerbangan
                    </button>
                </div>

            </form>
        </div>
    </main>

    <footer class="border-t border-[#E8E8ED] bg-[#F5F5F7] text-[#86868B] text-xs py-8">
        <div class="max-w-6xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                &copy; {{ date('Y') }} Easily Travel. All rights reserved. Built with precision by Daffa.
            </div>
            <div class="flex gap-6">
                <a href="#" class="hover:underline">Syarat & Ketentuan</a>
                <a href="#" class="hover:underline">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>

</body>

</html>