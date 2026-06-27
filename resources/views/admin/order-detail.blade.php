<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #{{ $booking->booking_code }} — Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-[#F5F5F7] text-[#1D1D1F] antialiased py-10 px-6">

    <div class="max-w-4xl mx-auto flex flex-col gap-6">
        <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-500 hover:text-black">← Kembali ke
            List Dashboard</a>

        @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-600 px-4 py-3 rounded-xl text-xs font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- MANIFEST DATA PENUMPANG (2 COLS) -->
            <div class="md:col-span-2 flex flex-col gap-6">
                <div class="bg-white rounded-3xl border border-[#E8E8ED] p-6 shadow-xs">
                    <h2 class="text-base font-bold mb-4">Data Manifest Penumpang (Siap Copy Paste)[cite: 1]</h2>
                    <div class="flex flex-col gap-4">
                        @foreach($booking->passengers as $p)
                            <div class="p-4 bg-[#F5F5F7] rounded-xl text-xs relative">
                                <button
                                    onclick="navigator.clipboard.writeText('Nama: {{ $p->full_name }}, Identitas: {{ $p->id_number }}'); alert('Data penumpang berhasil disalin ke clipboard![cite: 1]')"
                                    class="absolute top-3 right-3 bg-white border text-[10px] font-semibold px-2 py-1 rounded-md hover:bg-gray-50 cursor-pointer">
                                    📋 Salin Data[cite: 1]
                                </button>
                                <div class="grid grid-cols-2 gap-2">
                                    <div><span class="text-gray-400 block font-medium">Nama Lengkap</span> <strong
                                            class="text-sm text-[#1D1D1F]">{{ $p->full_name }}</strong></div>
                                    <div><span class="text-gray-400 block font-medium">No.
                                            {{ strtoupper($p->id_type) }}</span> <code
                                            class="font-bold">{{ $p->id_number }}</code></div>
                                    <div><span class="text-gray-400 block font-medium">Tanggal Lahir</span>
                                        <span>{{ $p->dob }}</span>
                                    </div>
                                    <div><span class="text-gray-400 block font-medium">Kewarganegaraan</span>
                                        <span>{{ $p->nationality }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- UPDATE STATUS CONTROLLER CONTROL (1 COL) -->
            <div>
                <div class="flex flex-col gap-6">

                    <div class="bg-white rounded-3xl border border-[#E8E8ED] p-6 shadow-xs">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Kontrol Operasional
                        </h3>
                        <form action="{{ route('admin.order.update', $booking->id) }}" method="POST"
                            class="flex flex-col gap-4">
                            @csrf
                            <div>
                                <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Status Alur
                                    Tiket</label>
                                <select name="order_status"
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl px-3 py-2 text-xs font-medium outline-none focus:bg-white focus:border-black">
                                    <option value="Pending Payment" {{ $booking->order_status == 'Pending Payment' ? 'selected' : '' }}>Pending Payment</option>
                                    <option value="Paid" {{ $booking->order_status == 'Paid' ? 'selected' : '' }}>Paid
                                        (Lunas)</option>
                                    <option value="Processing" {{ $booking->order_status == 'Processing' ? 'selected' : '' }}>Processing (Sedang Dibelikan Manual)</option>
                                    <option value="Ticket Uploaded" {{ $booking->order_status == 'Ticket Uploaded' ? 'selected' : '' }}>Ticket Uploaded</option>
                                    <option value="Completed" {{ $booking->order_status == 'Completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                                    <option value="Cancelled" {{ $booking->order_status == 'Cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Catatan Admin
                                    (Internal)</label>
                                <textarea name="admin_notes" rows="3"
                                    placeholder="Masukkan nomor booking asli dari maskapai..."
                                    class="w-full bg-[#F5F5F7] border border-transparent rounded-xl p-3 text-xs outline-none focus:bg-white focus:border-black">{{ $booking->admin_notes }}</textarea>
                            </div>
                            <button type="submit"
                                class="w-full bg-[#1D1D1F] text-white font-semibold text-xs py-3 rounded-xl hover:bg-black transition text-center cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <div class="bg-white rounded-3xl border border-[#E8E8ED] p-6 shadow-xs">
                        <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Upload E-Ticket Resmi
                        </h3>

                        @if($booking->ticket_file_path)
                            <div
                                class="mb-4 p-3 bg-green-50 text-green-700 rounded-xl text-xs font-medium flex items-center justify-between">
                                <span>📄 E-Tiket sudah terupload</span>
                                <a href="{{ asset('storage/' . $booking->ticket_file_path) }}" target="_blank"
                                    class="underline hover:text-green-900">Lihat PDF</a>
                            </div>
                        @endif

                        <form action="{{ route('admin.order.upload-ticket', $booking->id) }}" method="POST"
                            enctype="multipart/form-data" class="flex flex-col gap-4">
                            @csrf
                            <div>
                                <label class="text-[10px] font-bold text-gray-500 uppercase block mb-1">Pilih File PDF
                                    Tiket</label>
                                <input type="file" name="ticket_file" accept="application/pdf" required
                                    class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                            </div>
                            <button type="submit"
                                class="w-full bg-blue-600 text-white font-semibold text-xs py-3 rounded-xl hover:bg-blue-700 transition text-center cursor-pointer">
                                📤 Upload & Kirim ke Pembeli
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>

</body>

</html>