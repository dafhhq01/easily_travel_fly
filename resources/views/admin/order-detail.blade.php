<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Transaksi #{{ $booking->booking_code }} — Admin</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            /* Slate 50 ultra clean */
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
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col">

    @include('admin.header')

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-2">
            <div>
                <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                    <span>Admin Panel</span>
                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                    <span>Transactions</span>
                    <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                    <span class="text-slate-500">#{{ $booking->booking_code }}</span>
                </div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Detail Transaksi</h1>
                <p class="text-xs text-slate-400 mt-0.5">Kelola data manifest penumpang, perbarui status order, dan
                    upload dokumen e-tiket.</p>
            </div>

            <a href="{{ route('admin.dashboard') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition active:scale-95 shadow-xs self-start md:self-auto">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Dashboard</span>
            </a>
        </div>

        @if(session('success'))
            <div
                class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 flex items-center gap-2 shadow-xs">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                        <i data-lucide="users" class="w-4 h-4 text-red-500"></i>
                        <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Data Manifest Penumpang <span
                                class="text-slate-400 font-medium text-xs">({{ count($booking->passengers) }}
                                Orang)</span></h2>
                    </div>

                    <div
                        class="mb-6 p-4 bg-slate-950 text-white rounded-xl flex flex-col sm:flex-row items-center justify-between gap-4 shadow-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-white/10 rounded-lg flex items-center justify-center">
                                <i data-lucide="plane-takeoff" class="w-4 h-4 text-red-400"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span
                                        class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Rute
                                        Penerbangan</span>

                                    <span
                                        class="text-[9px] bg-white/10 text-white px-1.5 py-0.5 rounded font-bold tracking-wider">
                                        {{ $booking->flight->airline->name }} • {{ $booking->flight->flight_number }}
                                    </span>
                                </div>

                                <span class="text-xs font-bold font-mono tracking-wide">
                                    {{ $booking->flight->departureAirport->city_name }}
                                    ({{ $booking->flight->departureAirport->iata_code }})
                                    →
                                    {{ $booking->flight->arrivalAirport->city_name }}
                                    ({{ $booking->flight->arrivalAirport->iata_code }})
                                </span>
                            </div>
                        </div>
                        <div class="text-right sm:text-right self-start sm:self-auto">
                            <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest block">Jadwal
                                Keberangkatan</span>
                            <span
                                class="text-xs font-bold">{{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d F Y — H:i') }}
                                WIB</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-5">
                        @foreach($booking->passengers as $p)
                            <div
                                class="p-5 bg-slate-50/60 border border-slate-200/60 rounded-2xl relative group/card transition hover:border-slate-300 hover:bg-white hover:shadow-xs">

                                <button
                                    onclick="navigator.clipboard.writeText('Titel: {{ $p->title ?? 'Mr/Mrs' }}\nNama: {{ $p->full_name }}\nNIK: {{ $p->ktp_number ?? '-' }}\nPaspor: {{ $p->passport_number ?? '-' }}\nBagasi Ekstra: {{ $booking->baggage_price > 0 ? '5 KG' : '0 KG' }}'); showToast('Data {{ $p->full_name }} berhasil disalin!')"
                                    class="absolute top-4 right-4 bg-white hover:bg-slate-950 border border-slate-200 hover:border-slate-950 text-slate-700 hover:text-white text-[10px] font-bold px-3 py-1.5 rounded-lg transition active:scale-95 cursor-pointer shadow-xs flex items-center gap-1.5">
                                    <i data-lucide="copy" class="w-3 h-3"></i>
                                    <span>Salin Manifes</span>
                                </button>

                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-y-4 gap-x-6">
                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Nama
                                            Lengkap</span>
                                        <strong
                                            class="text-xs font-bold text-slate-900 tracking-tight block">{{ $p->title ?? '' }}
                                            {{ $p->full_name }}</strong>
                                    </div>

                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Bagasi
                                            Ekstra</span>
                                        <span
                                            class="inline-flex items-center text-xs font-bold font-mono {{ $booking->baggage_price > 0 ? 'text-amber-600' : 'text-slate-500' }}">
                                            <i data-lucide="luggage" class="w-3.5 h-3.5 mr-1 text-slate-400"></i>
                                            {{ $booking->baggage_price > 0 ? '+5 KG' : 'Tanpa Tambahan' }}
                                        </span>
                                    </div>

                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Kewarganegaraan</span>
                                        <span
                                            class="text-xs font-bold text-slate-700 uppercase tracking-wide flex items-center gap-1">
                                            <i data-lucide="globe" class="w-3.5 h-3.5 text-slate-400"></i>
                                            {{ $p->nationality }}
                                        </span>
                                    </div>

                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">Tanggal
                                            Lahir</span>
                                        <span class="text-xs font-semibold text-slate-700 flex items-center gap-1">
                                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-slate-400"></i>
                                            {{ \Carbon\Carbon::parse($p->dob)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>

                                    <div>
                                        <span
                                            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-0.5">No.
                                            HP Darurat</span>
                                        <span class="text-xs font-semibold text-slate-700 flex items-center gap-1">
                                            <i data-lucide="phone" class="w-3.5 h-3.5 text-slate-400"></i>
                                            {{ $p->phone_emergency ?? '-' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="border-t border-slate-200/60 mt-4 pt-4 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div
                                        class="bg-white border border-slate-200/80 rounded-xl p-3 flex flex-col justify-between gap-2">
                                        <div>
                                            <span
                                                class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Identitas
                                                KTP</span>
                                            @if($p->ktp_number)
                                                <code
                                                    class="font-bold font-mono text-xs bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200 inline-block tracking-wider">{{ $p->ktp_number }}</code>
                                            @else
                                                <span class="text-xs font-medium text-amber-600 italic">Tidak mengisi</span>
                                            @endif
                                        </div>
                                        @if($p->ktp_path)
                                            <div class="flex gap-2">
                                                <a href="{{ asset('storage/' . $p->ktp_path) }}" target="_blank"
                                                    class="flex-1 text-center inline-flex items-center justify-center gap-1 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-[10px] py-1 rounded-lg transition shadow-2xs">
                                                    <i data-lucide="eye" class="w-3 h-3"></i> Lihat KTP
                                                </a>
                                                <a href="{{ asset('storage/' . $p->ktp_path) }}"
                                                    download="KTP_{{ Str::slug($p->full_name) }}"
                                                    class="inline-flex items-center justify-center bg-slate-950 hover:bg-red-500 text-white px-2.5 rounded-lg transition shadow-2xs">
                                                    <i data-lucide="download" class="w-3 h-3"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>

                                    <div
                                        class="bg-white border border-slate-200/80 rounded-xl p-3 flex flex-col justify-between gap-2">
                                        <div>
                                            <span
                                                class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block mb-1">Identitas
                                                Paspor</span>
                                            @if($p->passport_number)
                                                <code
                                                    class="font-bold font-mono text-xs bg-slate-100 text-slate-800 px-2 py-0.5 rounded border border-slate-200 inline-block tracking-wider">{{ $p->passport_number }}</code>
                                            @else
                                                <span class="text-xs font-medium text-amber-600 italic">Tidak mengisi</span>
                                            @endif
                                        </div>
                                        @if($p->passport_path)
                                            <div class="flex gap-2">
                                                <a href="{{ asset('storage/' . $p->passport_path) }}" target="_blank"
                                                    class="flex-1 text-center inline-flex items-center justify-center gap-1 bg-slate-50 hover:bg-slate-100 border border-slate-200 text-slate-700 font-bold text-[10px] py-1 rounded-lg transition shadow-2xs">
                                                    <i data-lucide="eye" class="w-3 h-3"></i> Lihat Paspor
                                                </a>
                                                <a href="{{ asset('storage/' . $p->passport_path) }}"
                                                    download="PASPOR_{{ Str::slug($p->full_name) }}"
                                                    class="inline-flex items-center justify-center bg-slate-950 hover:bg-red-500 text-white px-2.5 rounded-lg transition shadow-2xs">
                                                    <i data-lucide="download" class="w-3 h-3"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-6 lg:sticky lg:top-24">

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm mb-6">
                    <div class="flex items-center gap-2 mb-4 pb-3 border-b border-slate-100">
                        <i data-lucide="receipt" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Rincian Ekstra & Harga</h3>
                    </div>

                    <div class="space-y-3 text-xs font-semibold text-slate-600">
                        <!-- Tambahan: Kelas Penerbangan & Tipe Pesawat -->
                        <div
                            class="flex justify-between items-center bg-slate-50 p-2 rounded-lg border border-slate-100 mb-2">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Kelas</span>
                                <span class="text-slate-900 font-extrabold">{{ $booking->flight->class }}</span>
                            </div>
                            <div class="flex flex-col gap-0.5 text-right">
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-widest">Tipe
                                    Pesawat</span>
                                <span class="text-slate-700">{{ $booking->flight->airplane_name }}</span>
                            </div>
                        </div>

                        <div class="flex justify-between">
                            <span>Tipe Perjalanan</span>
                            <span
                                class="text-slate-900 font-bold uppercase tracking-wider bg-slate-100 px-2 py-0.5 rounded">
                                {{ $booking->trip_type == 'round_trip' ? 'Pulang Pergi (PP)' : 'One Way' }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Total Penumpang</span>
                            <span class="text-slate-900 font-bold">{{ count($booking->passengers) }} Orang</span>
                        </div>

                        <div class="flex justify-between">
                            <span>Asuransi ({{ count($booking->passengers) }} × 75rb)</span>
                            <span
                                class="{{ $booking->insurance_price > 0 ? 'text-emerald-600' : 'text-slate-400' }} font-bold">
                                {{ $booking->insurance_price > 0 ? 'IDR ' . number_format($booking->insurance_price, 0, ',', '.') : 'IDR 0' }}
                            </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span>Bagasi 5KG ({{ count($booking->passengers) }} × 150rb)</span>
                            <span
                                class="{{ $booking->baggage_price > 0 ? 'text-amber-600' : 'text-slate-400' }} font-bold">
                                {{ $booking->baggage_price > 0 ? 'IDR ' . number_format($booking->baggage_price, 0, ',', '.') : 'IDR 0' }}
                            </span>
                        </div>

                        <div class="pt-4 mt-2 border-t border-slate-100 flex justify-between items-end">
                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total
                                Pembayaran</span>
                            <span class="text-lg font-extrabold text-slate-900 font-mono">
                                IDR {{ number_format($booking->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                        <i data-lucide="sliders" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Kontrol Operasional</h3>
                    </div>

                    <form action="{{ route('admin.order.update', $booking->id) }}" method="POST"
                        class="flex flex-col gap-4">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Status
                                Alur Tiket</label>
                            <div class="relative flex items-center">
                                <select name="order_status"
                                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                                    <option value="Pending Payment" {{ $booking->order_status == 'Pending Payment' ? 'selected' : '' }}>Pending Payment</option>
                                    <option value="Paid" {{ $booking->order_status == 'Paid' ? 'selected' : '' }}>Paid
                                        (Lunas)</option>
                                    <option value="Processing" {{ $booking->order_status == 'Processing' ? 'selected' : '' }}>Processing (Manual)</option>
                                    <option value="Ticket Uploaded" {{ $booking->order_status == 'Ticket Uploaded' ? 'selected' : '' }}>Ticket Uploaded</option>
                                    <option value="Completed" {{ $booking->order_status == 'Completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                                    <option value="Cancelled" {{ $booking->order_status == 'Cancelled' ? 'selected' : '' }}>Cancelled (Batal)</option>
                                </select>
                                <i data-lucide="chevron-down"
                                    class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Catatan
                                Admin (Internal)</label>
                            <textarea name="admin_notes" rows="3"
                                placeholder="Masukkan nomor booking asli dari maskapai..."
                                class="w-full bg-slate-50 border border-slate-200/60 rounded-xl p-3.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition resize-none">{{ $booking->admin_notes }}</textarea>
                        </div>

                        <button type="submit"
                            class="w-full bg-slate-950 hover:bg-slate-900 text-white font-bold text-xs py-3 tracking-wide rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 mt-2 cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </form>
                </div>

                <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                        <i data-lucide="file-text" class="w-4 h-4 text-slate-400"></i>
                        <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Upload E-Ticket Resmi</h3>
                    </div>

                    @if($booking->ticket_file_path)
                        <div
                            class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200/60 text-emerald-700 rounded-xl text-xs font-bold flex items-center justify-between shadow-xs">
                            <div class="flex items-center gap-2">
                                <i data-lucide="file-check-2" class="w-4 h-4"></i>
                                <span>E-Tiket sudah terupload</span>
                            </div>
                            <a href="{{ asset('storage/' . $booking->ticket_file_path) }}" target="_blank"
                                class="bg-white border border-emerald-200 text-emerald-700 hover:bg-emerald-700 hover:text-white px-2.5 py-1 rounded-md transition font-bold text-[10px]">
                                Lihat PDF
                            </a>
                        </div>
                    @endif

                    <form action="{{ route('admin.order.upload-ticket', $booking->id) }}" method="POST"
                        enctype="multipart/form-data" class="flex flex-col gap-4">
                        @csrf
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Pilih File
                                PDF Tiket</label>
                            <label
                                class="w-full flex flex-col items-center justify-center bg-slate-50 border border-dashed border-slate-200 hover:bg-slate-100/50 hover:border-slate-300 rounded-xl p-4 transition cursor-pointer group text-center">
                                <i data-lucide="upload-cloud"
                                    class="w-6 h-6 text-slate-400 group-hover:text-slate-600 mb-1.5 transition"></i>
                                <span class="text-xs font-bold text-slate-700 block">Pilih File PDF</span>
                                <span class="text-[10px] text-slate-400 block mt-0.5" id="fileNamePlaceholder">Maksimal
                                    ukuran file 5MB</span>
                                <input type="file" name="ticket_file" id="ticketFileInput" accept="application/pdf"
                                    required class="hidden" onchange="updateFileName(this)">
                            </label>
                        </div>

                        <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs py-3 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                            <i data-lucide="send" class="w-3.5 h-3.5"></i>
                            <span>Upload & Kirim Tiket</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <div id="toast"
        class="hidden fixed bottom-6 right-6 z-50 bg-slate-900 text-white text-xs font-bold px-4 py-3 rounded-xl shadow-xl border border-slate-800 flex items-center gap-2 transform translate-y-4 opacity-0 transition-all duration-300">
        <i data-lucide="check" class="w-4 h-4 text-emerald-400"></i>
        <span id="toastMessage">Data berhasil disalin!</span>
    </div>

    <script>
        lucide.createIcons();

        // Fungsi kustom untuk menampilkan toast tanpa alert popup bawaan browser yang merusak estetika
        function showToast(message) {
            const toast = document.getElementById('toast');
            document.getElementById('toastMessage').innerText = message;

            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.remove('translate-y-4', 'opacity-0');
            }, 10);

            setTimeout(() => {
                toast.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => {
                    toast.classList.add('hidden');
                }, 300);
            }, 3000);
        }

        // Mengubah text placeholder dropzone ketika ada file pdf dipilih
        function updateFileName(input) {
            const placeholder = document.getElementById('fileNamePlaceholder');
            if (input.files && input.files[0]) {
                placeholder.innerText = input.files[0].name;
                placeholder.classList.remove('text-slate-400');
                placeholder.classList.add('text-blue-600', 'font-bold');
            } else {
                placeholder.innerText = "Maksimal ukuran file 5MB";
                placeholder.classList.remove('text-blue-600', 'font-bold');
                placeholder.classList.add('text-slate-400');
            }
        }
    </script>
</body>

</html>