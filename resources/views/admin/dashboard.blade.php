<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Easily Travel</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="bg-[#F5F5F7] text-[#1D1D1F] antialiased">

    <!-- TOP CONTROL BAR -->
    <header class="bg-[#1D1D1F] text-white py-6 px-8 shadow-sm">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div>
                <span class="text-xs font-bold uppercase text-gray-400 tracking-widest">Easily Travel Control System</span>
                <h1 class="text-xl font-bold tracking-tight">Dashboard Manajemen Jastip</h1>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs text-red-400 hover:underline">Keluar Panel</button>
            </form>
        </div>
    </header>

    <!-- MAIN STATISTICS CONTENT -->
    <main class="max-w-6xl mx-auto px-6 py-10 flex flex-col gap-8">
        
        <!-- STATS COUNTER CARDS -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-[#E8E8ED] shadow-xs">
                <span class="block text-xs text-gray-400 font-medium uppercase">Total Pesanan</span>
                <span class="text-2xl font-bold mt-1 block">{{ $stats['total_orders'] }}</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#E8E8ED] shadow-xs">
                <span class="block text-xs text-gray-400 font-medium uppercase">Total Omset Sukses</span>
                <span class="text-2xl font-bold mt-1 block text-green-600">IDR {{ number_format($stats['total_revenue'], 0, ',', '.') }}</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#E8E8ED] shadow-xs">
                <span class="block text-xs text-gray-400 font-medium uppercase">Belum Bayar</span>
                <span class="text-2xl font-bold mt-1 block text-yellow-500">{{ $stats['pending_orders'] }}</span>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-[#E8E8ED] shadow-xs">
                <span class="block text-xs text-gray-400 font-medium uppercase">Siap Diproses (Paid)</span>
                <span class="text-2xl font-bold mt-1 block text-blue-600">{{ $stats['paid_orders'] }}</span>
            </div>
        </div>

        <!-- TABLE ORDERS INCOMING -->
        <div class="bg-white rounded-3xl border border-[#E8E8ED] p-6 shadow-xs overflow-hidden">
            <h2 class="text-base font-bold mb-4">Daftar Transaksi Masuk</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm border-collapse">
                    <thead>
                        <tr class="border-b border-[#F5F5F7] text-gray-400 font-medium text-xs uppercase">
                            <th class="py-3 px-4">Kode Booking</th>
                            <th class="py-3 px-4">Pemesan</th>
                            <th class="py-3 px-4">Rute & Maskapai</th>
                            <th class="py-3 px-4">Total Bayar</th>
                            <th class="py-3 px-4">Status Order</th>
                            <th class="py-3 px-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F5F5F7]">
                        @forelse($bookings as $b)
                        <tr class="hover:bg-[#FBFBFD] transition">
                            <td class="py-4 px-4 font-mono font-bold text-xs">{{ $b->booking_code }}</td>
                            <td class="py-4 px-4">
                                <span class="block font-medium">{{ $b->user->name }}</span>
                                <span class="text-xs text-gray-400">{{ $b->user->email }}</span>
                            </td>
                            <td class="py-4 px-4">
                                <span class="block font-medium">{{ $b->flight->airline->name }}</span>
                                <span class="text-xs text-gray-500">{{ $b->flight->departureAirport->iata_code }} → {{ $b->flight->arrivalAirport->iata_code }}</span>
                            </td>
                            <td class="py-4 px-4 font-semibold text-blue-600">IDR {{ number_format($b->total_price, 0, ',', '.') }}</td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase 
                                    {{ $b->order_status == 'Paid' ? 'bg-green-50 text-green-600' : '' }}
                                    {{ $b->order_status == 'Pending Payment' ? 'bg-yellow-50 text-yellow-600' : '' }}
                                    {{ $b->order_status == 'Processing' ? 'bg-blue-50 text-blue-600' : '' }}
                                    {{ $b->order_status == 'Completed' ? 'bg-gray-100 text-gray-600' : '' }}
                                    {{ $b->order_status == 'Cancelled' ? 'bg-red-50 text-red-600' : '' }}
                                ">
                                    {{ $b->order_status }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center">
                                <a href="{{ route('admin.order.show', $b->id) }}" class="inline-block bg-[#1D1D1F] text-white font-medium text-xs px-4 py-1.5 rounded-full hover:bg-black transition">
                                    Buka Detail Pesanan →
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-gray-400 font-light">Belum ada transaksi masuk dari pembeli.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </main>

</body>
</html>