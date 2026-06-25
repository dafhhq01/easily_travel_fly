<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Data Penumpang — Easily Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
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
            <span class="text-xl font-bold tracking-tight">Easily<span class="text-blue-600">Travel.</span></span>
            <span class="text-xs font-semibold text-gray-400 uppercase tracking-widest">Secure Checkout</span>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8">

        @if ($errors->any())
            <div
                class="md:col-span-3 bg-red-50 border border-red-200 text-red-600 px-6 py-4 rounded-2xl text-sm font-medium">
                <strong class="block mb-1">⚠️ Gagal menyimpan data, mohon cek kembali:</strong>
                <ul class="list-disc pl-5 space-y-0.5 font-light text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="md:col-span-2 flex flex-col gap-6">
            <form action="{{ route('checkout.store') }}" method="POST" class="flex flex-col gap-6">
                @csrf
                <!-- Input hidden untuk melempar metadata ke controller store -->
                <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                <input type="hidden" name="total_passengers" value="{{ $totalPassengers }}">
                <input type="hidden" name="insurance" value="{{ $hasInsurance }}">
                <input type="hidden" name="baggage_price" value="{{ $baggagePrice }}">

                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                    <h2 class="text-base font-bold tracking-tight mb-1">Data Pemesan (Kontak)</h2>
                    <p class="text-xs text-[#86868B] mb-4">E-Tiket dan info jastip akan dikirim ke kontak ini[cite: 33].
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-[11px] font-semibold text-[#86868B] uppercase">Nama Lengkap
                                Pemesan</label>
                            <input type="text" name="contact_name" value="{{ auth()->user()->name }}" required
                                class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                        </div>
                        <div>
                            <label class="text-[11px] font-semibold text-[#86868B] uppercase">Email</label>
                            <input type="email" name="contact_email" value="{{ auth()->user()->email }}" required
                                class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-[11px] font-semibold text-[#86868B] uppercase">Nomor WhatsApp
                                Aktif</label>
                            <input type="text" name="contact_phone" placeholder="Contoh: 08123456789" required
                                class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                        </div>
                    </div>
                </div>

                @for($i = 0; $i < $totalPassengers; $i++)
                    <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                        <div class="flex items-center justify-between border-b border-[#F5F5F7] pb-3 mb-4">
                            <h2 class="text-base font-bold tracking-tight">Penumpang #{{ $i + 1 }}</h2>
                            <span
                                class="text-[10px] font-bold uppercase bg-blue-50 text-blue-600 px-2.5 py-1 rounded-full">Adult
                                (Dewasa)</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="md:col-span-2">
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">Nama Lengkap (Sesuai
                                    KTP/Paspor)</label>
                                <input type="text" name="passengers[{{ $i }}][full_name]"
                                    value="{{ old('passengers.' . $i . '.full_name') }}" required
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">Tipe Identitas</label>
                                <select name="passengers[{{ $i }}][id_type]"
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                                    <option value="ktp" {{ old('passengers.' . $i . '.id_type') == 'ktp' ? 'selected' : '' }}>KTP
                                        (NIK)</option>
                                    <option value="passport" {{ old('passengers.' . $i . '.id_type') == 'passport' ? 'selected' : '' }}>Paspor</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">Nomor Identitas</label>
                                <input type="text" name="passengers[{{ $i }}][id_number]"
                                    value="{{ old('passengers.' . $i . '.id_number') }}" required
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">Tanggal Lahir</label>
                                <input type="date" name="passengers[{{ $i }}][dob]"
                                    value="{{ old('passengers.' . $i . '.dob') }}" required
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                            </div>
                            <div>
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">Kewarganegaraan</label>
                                <input type="text" name="passengers[{{ $i }}][nationality]"
                                    value="{{ old('passengers.' . $i . '.nationality', 'Indonesia') }}" required
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-[11px] font-semibold text-[#86868B] uppercase">No. HP Darurat
                                    (Opsional)</label>
                                <input type="text" name="passengers[{{ $i }}][phone_emergency]"
                                    value="{{ old('passengers.' . $i . '.phone_emergency') }}"
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-4 py-2.5 text-sm mt-1 focus:bg-white focus:border-blue-600 focus:ring-0 transition outline-none">
                            </div>
                        </div>
                    </div>
                @endfor

                <button type="submit"
                    class="w-full bg-blue-600 text-white font-semibold text-sm py-4 rounded-xl hover:bg-blue-700 transition shadow-md shadow-blue-100">
                    Simpan & Amankan Tiket Jastip Saya
                </button>
            </form>
        </div>

        <div>
            <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs sticky top-24">
                <h3 class="text-xs font-bold text-[#86868B] uppercase tracking-wider mb-3">Penerbangan Pilihan</h3>
                <div class="font-bold text-sm mb-1">{{ $flight->airline->name }}</div>
                <div class="text-xs text-gray-500 mb-4">{{ $flight->departureAirport->city_name }} →
                    {{ $flight->arrivalAirport->city_name }}
                </div>

                <div class="border-t border-[#F5F5F7] pt-4 flex flex-col gap-2 text-xs text-gray-600">
                    <div class="flex justify-between">
                        <span>Tiket ({{ $totalPassengers }}x)</span>
                        <span>IDR {{ number_format($flight->price * $totalPassengers, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Layanan Proteksi</span>
                        <span>IDR
                            {{ number_format($hasInsurance ? (50000 * $totalPassengers) : 0, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Extra Bagasi</span>
                        <span>IDR {{ number_format($baggagePrice, 0, ',', '.') }}</span>
                    </div>
                    <div
                        class="flex justify-between font-bold text-sm text-blue-600 border-t border-[#F5F5F7] pt-3 mt-2">
                        <span>Total Invoice</span>
                        <span>IDR {{ number_format($grandTotal, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </main>

</body>

</html>