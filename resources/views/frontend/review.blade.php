<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Pesanan Jastip — Easily Travel</title>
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
        <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
            <span class="text-xl font-bold tracking-tight">Easily<span class="text-blue-600">Travel.</span></span>
            <span
                class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-3 py-1 rounded-full uppercase tracking-wider">Menunggu
                Pembayaran</span>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12 flex flex-col gap-8">

        <div class="bg-blue-50 border border-blue-100 p-6 rounded-3xl">
            <h1 class="text-lg font-bold text-blue-900 mb-1">Amankan Tiket Anda Sekarang</h1>
            <p class="text-sm text-blue-700 font-light">
                Kode Booking Anda adalah <strong
                    class="font-semibold text-blue-900">{{ $booking->booking_code }}</strong>. Mohon periksa kembali
                data manifest penumpang di bawah ini sebelum melakukan pembayaran.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <div class="md:col-span-2 flex flex-col gap-6">

                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                    <h2 class="text-sm font-bold text-[#86868B] uppercase tracking-wider mb-4">Informasi Penerbangan
                    </h2>
                    <div class="flex justify-between items-center border-b border-[#F5F5F7] pb-4 mb-4">
                        <div>
                            <span
                                class="block font-bold text-base text-blue-600">{{ $booking->flight->airline->name }}</span>
                            <span class="text-xs text-gray-400">{{ $booking->flight->flight_number }} •
                                {{ $booking->flight->class }}</span>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-xs font-semibold bg-[#F5F5F7] px-2.5 py-1 rounded-full uppercase">{{ str_replace('_', ' ', $booking->trip_type) }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 items-center text-center md:text-left">
                        <div>
                            <span
                                class="block font-bold text-lg">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}</span>
                            <span
                                class="text-xs font-medium text-gray-500">{{ $booking->flight->departureAirport->city_name }}
                                ({{ $booking->flight->departureAirport->iata_code }})</span>
                        </div>
                        <div class="flex flex-col items-center">
                            <span class="text-[10px] text-gray-400">Direct</span>
                            <div class="w-full h-[1px] bg-gray-200 my-1"></div>
                        </div>
                        <div class="text-right">
                            <span
                                class="block font-bold text-lg">{{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}</span>
                            <span
                                class="text-xs font-medium text-gray-500">{{ $booking->flight->arrivalAirport->city_name }}
                                ({{ $booking->flight->arrivalAirport->iata_code }})</span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs">
                    <h2 class="text-sm font-bold text-[#86868B] uppercase tracking-wider mb-4">Manifest Penumpang</h2>
                    <div class="flex flex-col gap-4">
                        @foreach($booking->passengers as $index => $passenger)
                            <div class="flex items-start gap-4 p-4 bg-[#F5F5F7] rounded-2xl text-sm">
                                <div
                                    class="w-8 h-8 bg-white rounded-full flex items-center justify-center font-bold text-xs text-gray-500">
                                    {{ $index + 1 }}
                                </div>
                                <div class="flex-1 grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    <div>
                                        <span class="text-[10px] font-bold text-[#86868B] block uppercase">Nama
                                            Lengkap</span>
                                        <span class="font-semibold">{{ $passenger->full_name }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-[#86868B] block uppercase">Identitas
                                            ({{ strtoupper($passenger->id_type) }})</span>
                                        <span class="font-mono text-xs">{{ $passenger->id_number }}</span>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-[#86868B] block uppercase">Tanggal
                                            Lahir</span>
                                        <span>{{ \Carbon\Carbon::parse($passenger->dob)->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-[#86868B] block uppercase">Kewarganegaraan</span>
                                        <span>{{ $passenger->nationality }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>

            <div>
                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs sticky top-24">
                    <h3 class="text-xs font-bold text-[#86868B] uppercase tracking-wider mb-4">Total Pembayaran</h3>

                    <div class="flex justify-between items-baseline mb-6 border-b border-[#F5F5F7] pb-4">
                        <span class="text-xs font-medium text-gray-500">Total Tagihan</span>
                        <span class="text-2xl font-bold text-blue-600">IDR
                            {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>

                    <div class="w-full">
                        <button type="button" id="pay-button"
                            class="w-full bg-blue-600 text-white font-semibold text-xs py-4 rounded-xl hover:bg-blue-700 transition tracking-wide shadow-sm mb-3 cursor-pointer text-center block">
                            💳 Bayar via Midtrans Sekarang
                        </button>
                    </div>

                    <p class="text-[10px] text-center text-[#86868B] font-light leading-relaxed">
                        Sistem jastip tiket Easily Travel menjamin enkripsi data end-to-end aman. Tiket diproses instan
                        setelah pembayaran divalidasi sistem.
                    </p>
                </div>
            </div>

        </div>

    </main>

    <!-- Script Instan Snap Midtrans Sandbox -->
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>

    <script type="text/javascript">
        const payButton = document.getElementById('pay-button');

        payButton.addEventListener('click', function () {
            // Ubah teks tombol pas diklik biar kerasa interaktif premium
            payButton.innerText = 'Memuat Pembayaran...';
            payButton.disabled = true;

            // Panggil API Route Laravel kita via Fetch untuk menjemput Snap Token
            fetch("{{ route('checkout.payment.token', $booking->id) }}")
                .then(response => response.json())
                .then(data => {
                    if (data.token) {
                        payButton.innerText = '💳 Bayar via Midtrans Sekarang';
                        payButton.disabled = false;

                        // Pemicu Pop-Up Snap Midtrans Melayang di Layar Web
                        window.snap.pay(data.token, {
                            onSuccess: function (result) {
                                alert("Pembayaran sukses! Tiket jastip Anda segera diproses.");
                                window.location.href = "{{ route('dashboard') }}";
                            },
                            onPending: function (result) {
                                alert("Menunggu pembayaran Anda.");
                                window.location.href = "{{ route('dashboard') }}";
                            },
                            onError: function (result) {
                                alert("Pembayaran gagal, mohon coba kembali.");
                                payButton.innerText = '💳 Bayar via Midtrans Sekarang';
                            },
                            onClose: function () {
                                alert('Anda menutup halaman pembayaran sebelum selesai.');
                                payButton.innerText = '💳 Bayar via Midtrans Sekarang';
                            }
                        });
                    } else {
                        alert('Gagal mengambil token pembayaran: ' + data.error);
                        payButton.innerText = '💳 Bayar via Midtrans Sekarang';
                        payButton.disabled = false;
                    }
                })
                .catch(error => {
                    alert('Terjadi kesalahan koneksi sistem.');
                    payButton.innerText = '💳 Bayar via Midtrans Sekarang';
                    payButton.disabled = false;
                });
        });
    </script>

</body>

</html>