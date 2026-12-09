<x-layouts.admin title="Edit Penerbangan #{{ $flight->flight_number }} — Admin">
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
                <p class="text-xs text-slate-400 mt-0.5">Modifikasi nominal tarif operasional, rute pangkalan, atau jam
                    operasional aktif.</p>
            </div>

            <a href="{{ route('admin.flights.index') }}"
                class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition active:scale-95 shadow-xs self-start sm:self-auto">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Katalog</span>
            </a>
        </div>

        <div class="bg-white border border-slate-100 rounded-2xl p-6 md:p-8 shadow-sm">
            <div class="flex items-center gap-2 mb-6 pb-3 border-b border-slate-100">
                <i data-lucide="edit-3" class="w-4 h-4 text-red-500"></i>
                <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Formulir Pembaruan Data</h2>
            </div>

            <form action="{{ route('admin.flights.update', $flight->id) }}" method="POST"
                class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Maskapai</label>
                    <div class="relative flex items-center">
                        <select name="airline_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airlines as $airline)
                                <option value="{{ $airline->id }}" {{ $flight->airline_id == $airline->id ? 'selected' : '' }}>{{ $airline->name }}</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nomor
                        Penerbangan</label>
                    <input type="text" name="flight_number" value="{{ $flight->flight_number }}" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kelas
                        Kabin</label>
                    <div class="relative flex items-center">
                        <select name="class"
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            <option value="Ekonomi" {{ $flight->class == 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                            <option value="Bisnis" {{ $flight->class == 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                            <option value="First Class" {{ $flight->class == 'First Class' ? 'selected' : '' }}>First
                                Class</option>
                        </select>
                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Harga Tiket Baru
                        (IDR)</label>
                    <div class="relative flex items-center">
                        <span class="text-xs font-bold text-slate-400 absolute left-3.5 pointer-events-none">Rp</span>
                        <input type="number" name="price" value="{{ $flight->price }}" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl pl-9 pr-3.5 py-2.5 text-xs font-extrabold text-slate-900 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Bandara
                        Asal</label>
                    <div class="relative flex items-center">
                        <select name="departure_airport_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ $flight->departure_airport_id == $airport->id ? 'selected' : '' }}>{{ $airport->city_name }} ({{ $airport->iata_code }})</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Bandara
                        Tujuan</label>
                    <div class="relative flex items-center">
                        <select name="arrival_airport_id" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                            @foreach($airports as $airport)
                                <option value="{{ $airport->id }}" {{ $flight->arrival_airport_id == $airport->id ? 'selected' : '' }}>{{ $airport->city_name }} ({{ $airport->iata_code }})</option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down"
                            class="w-4 h-4 text-slate-400 absolute right-3.5 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Waktu
                        Berangkat</label>
                    <input type="datetime-local" name="departure_time"
                        value="{{ \Carbon\Carbon::parse($flight->departure_time)->format('Y-m-d\TH:i') }}" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Waktu Tiba</label>
                    <input type="datetime-local" name="arrival_time"
                        value="{{ \Carbon\Carbon::parse($flight->arrival_time)->format('Y-m-d\TH:i') }}" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                        Pesawat</label>
                    <input type="text" name="airplane_name" value="{{ $flight->airplane_name }}" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Sisa Kursi</label>
                    <input type="number" name="available_seats" value="{{ $flight->available_seats }}" required
                        class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 transition">
                </div>

                <div class="sm:col-span-2 flex justify-end mt-4">
                    <button type="submit"
                        class="w-full sm:w-auto bg-slate-950 hover:bg-slate-900 text-white font-bold text-xs px-6 py-3.5 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan & Perbarui Penerbangan</span>
                    </button>
                </div>
            </form>
        </div>
    <script>
        lucide.createIcons();
    </script>
</x-layouts.admin>