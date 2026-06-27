<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Saya — Easily Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#FBFBFD] text-[#1D1D1F] antialiased">

    <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-md border-b border-[#E8E8ED]">
        <div class="max-w-4xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-tight">Easily<span class="text-blue-600">Travel.</span></a>
            <div class="flex items-center gap-4">
                <span class="text-xs font-medium text-gray-500">{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-red-500 hover:underline cursor-pointer">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="max-w-4xl mx-auto px-6 py-12 flex flex-col gap-8">
        
        <div>
            <h1 class="text-2xl font-bold tracking-tight mb-1">Riwayat Pesanan Jastip</h1>
            <p class="text-sm text-gray-400 font-light">Pantau status tiket penerbangan dan download e-ticket Anda di sini.</p>
        </div>

        <div class="flex flex-col gap-6">
            @forelse($bookings as $booking)
                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-6 shadow-xs flex flex-col md:flex-row justify-between items-start md:items-center gap-6 transition hover:shadow-md">
                    
                    <div class="flex-1 flex flex-col gap-3">
                        <div class="flex items-center gap-3">
                            <span class="font-mono font-bold text-xs bg-gray-100 px-2.5 py-1 rounded-md">{{ $booking->booking_code }}</span>
                            <span class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($booking->created_at)->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        
                        <div>
                            <span class="block font-bold text-base text-blue-600">{{ $booking->flight->airline->name }}</span>
                            <span class="text-sm font-medium text-gray-700">
                                {{ $booking->flight->departureAirport->city_name }} ({{ $booking->flight->departureAirport->iata_code }}) 
                                → 
                                {{ $booking->flight->arrivalAirport->city_name }} ({{ $booking->flight->arrivalAirport->iata_code }})
                            </span>
                        </div>

                        <div class="text-xs font-semibold text-gray-500">
                            Total Bayar: <span class="text-black font-bold">IDR {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col items-end gap-3 w-full md:w-auto border-t md:border-t-0 border-gray-100 pt-4 md:pt-0">
                        <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wide
                            {{ $booking->order_status == 'Paid' ? 'bg-green-50 text-green-600 border border-green-100' : '' }}
                            {{ $booking->order_status == 'Pending Payment' ? 'bg-yellow-50 text-yellow-600 border border-yellow-100' : '' }}
                            {{ $booking->order_status == 'Processing' ? 'bg-blue-50 text-blue-600 border border-blue-100' : '' }}
                            {{ $booking->order_status == 'Ticket Uploaded' ? 'bg-purple-50 text-purple-600 border border-purple-100' : '' }}
                            {{ $booking->order_status == 'Completed' ? 'bg-gray-100 text-gray-600' : '' }}
                            {{ $booking->order_status == 'Cancelled' ? 'bg-red-50 text-red-600' : '' }}
                        ">
                            {{ $booking->order_status == 'Ticket Uploaded' ? 'Tiket Tersedia' : $booking->order_status }}
                        </span>

                        @if($booking->ticket_file_path)
                            <a href="{{ asset('storage/' . $booking->ticket_file_path) }}" target="_blank" class="w-full md:w-auto bg-[#1D1D1F] text-white font-medium text-xs px-5 py-2.5 rounded-xl text-center hover:bg-black transition tracking-wide shadow-sm flex items-center justify-center gap-2">
                                📥 Download E-Ticket (PDF)
                            </a>
                        @else
                            <button disabled class="w-full md:w-auto bg-gray-100 text-gray-400 font-medium text-xs px-5 py-2.5 rounded-xl text-center cursor-not-allowed">
                                ⏳ Menunggu Tiket Diproses
                            </button>
                        @endif
                    </div>

                </div>
            @empty
                <div class="bg-white border border-[#E8E8ED] rounded-3xl p-12 text-center shadow-xs">
                    <span class="text-4xl block mb-3">✈️</span>
                    <h3 class="text-base font-bold text-gray-700 mb-1">Belum Ada Riwayat Penerbangan</h3>
                    <p class="text-xs text-gray-400 font-light mb-6">Anda belum pernah melakukan pemesanan tiket jastip apa pun.</p>
                    <a href="/" class="inline-block bg-blue-600 text-white font-medium text-xs px-6 py-3 rounded-xl hover:bg-blue-700 transition"> Cari Tiket Sekarang</a>
                </div>
            @endforelse
        </div>

    </main>

</body>
</html>