<x-layouts.admin title="Edit Penerbangan #{{ $flight->flight_number }} — Admin">

    @php
        $locked = $flight->isLockedByBookings();
        $selectedClass = old('class', $flight->class);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-2">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span>Flights</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Edit #{{ $flight->flight_number }}</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Penyesuaian Penerbangan</h1>
            <p class="text-xs text-slate-400 mt-0.5">Modifikasi nominal tarif operasional, rute pangkalan, atau jam operasional aktif.</p>
        </div>

        <a href="{{ route('admin.flights.index') }}"
            class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition active:scale-95 shadow-xs self-start sm:self-auto whitespace-nowrap">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Katalog</span>
        </a>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 flex items-center gap-2 shadow-xs">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-3.5 rounded-xl text-xs font-bold border border-red-200/60 flex items-center gap-2 shadow-xs">
            <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-xl text-xs font-bold border border-red-200/80 shadow-xs">
            <div class="flex items-center gap-2 mb-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 shrink-0"></i>
                <span>Gagal memperbarui jadwal. Periksa kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside font-semibold text-red-700/90 pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($locked)
        <div class="bg-amber-50 text-amber-800 p-4 rounded-xl text-xs font-semibold border border-amber-200/80 flex items-start gap-2.5 shadow-xs">
            <i data-lucide="lock" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
            <span>Penerbangan ini sudah memiliki booking/hold aktif. Atribut perjalanan (maskapai, nomor, rute, jadwal, kelas) tidak dapat diubah dan kapasitas kursi tidak boleh diturunkan di bawah jumlah terpesan.</span>
        </div>
    @endif

    <div class="bg-white border border-slate-100 rounded-2xl p-6 md:p-8 shadow-sm max-w-4xl">
        <div class="flex items-center gap-2 mb-6 pb-3 border-b border-slate-100">
            <i data-lucide="edit-3" class="w-4 h-4 text-red-500"></i>
            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Formulir Pembaruan Data</h2>
        </div>

        <form action="{{ route('admin.flights.update', $flight->id) }}" method="POST"
            class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label for="edit-airline" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Maskapai</label>
                <div class="relative flex items-center">
                    <select id="edit-airline" name="airline_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airlines as $airline)
                            <option value="{{ $airline->id }}" {{ (string) old('airline_id', $flight->airline_id) === (string) $airline->id ? 'selected' : '' }}>
                                {{ $airline->name }} ({{ $airline->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-number" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nomor Penerbangan</label>
                <input id="edit-number" type="text" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-class" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Kelas Kabin</label>
                <div class="relative flex items-center">
                    <select id="edit-class" name="class"
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="Ekonomi" {{ $selectedClass === 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Bisnis" {{ $selectedClass === 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                        @if($selectedClass === 'Business')
                            <option value="Business" selected>Business</option>
                        @endif
                        <option value="First Class" {{ $selectedClass === 'First Class' ? 'selected' : '' }}>First Class</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-price" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Harga Tiket Baru (IDR)</label>
                <div class="relative flex items-center">
                    <span class="text-xs font-bold text-slate-400 absolute left-3.5 pointer-events-none">Rp</span>
                    <input id="edit-price" type="number" name="price" value="{{ old('price', (int) $flight->price) }}" min="0" step="1" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-9 pr-3.5 text-xs font-extrabold text-slate-900 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-dep" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Bandara Asal</label>
                <div class="relative flex items-center">
                    <select id="edit-dep" name="departure_airport_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ (string) old('departure_airport_id', $flight->departure_airport_id) === (string) $airport->id ? 'selected' : '' }}>
                                {{ $airport->city_name }} ({{ $airport->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-arr" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Bandara Tujuan</label>
                <div class="relative flex items-center">
                    <select id="edit-arr" name="arrival_airport_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ (string) old('arrival_airport_id', $flight->arrival_airport_id) === (string) $airport->id ? 'selected' : '' }}>
                                {{ $airport->city_name }} ({{ $airport->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-dep-time" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Waktu Berangkat</label>
                <input id="edit-dep-time" type="datetime-local" name="departure_time"
                    value="{{ old('departure_time', \Carbon\Carbon::parse($flight->departure_time)->format('Y-m-d\TH:i')) }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-arr-time" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Waktu Tiba</label>
                <input id="edit-arr-time" type="datetime-local" name="arrival_time"
                    value="{{ old('arrival_time', \Carbon\Carbon::parse($flight->arrival_time)->format('Y-m-d\TH:i')) }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-plane" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nama Pesawat</label>
                <input id="edit-plane" type="text" name="airplane_name" value="{{ old('airplane_name', $flight->airplane_name) }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="edit-seats" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Sisa Kursi</label>
                <input id="edit-seats" type="number" name="available_seats" value="{{ old('available_seats', $flight->available_seats) }}" min="0" step="1" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="sm:col-span-2 flex items-center justify-end gap-2.5 mt-2 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.flights.index') }}"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Batal
                </a>
                <button type="submit"
                    class="w-full sm:w-auto bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-6 py-2.5 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                    <i data-lucide="save" class="w-4 h-4"></i>
                    <span>Simpan & Perbarui Penerbangan</span>
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>