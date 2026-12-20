<x-layouts.admin title="Kelola Jadwal & Harga — Admin">

    @php
        $hasFlightFilter = request()->anyFilled([
            'search',
            'filter_airline',
            'filter_class',
            'filter_status',
            'filter_date',
        ]);
        $totalFlights = $flights instanceof \Illuminate\Pagination\LengthAwarePaginator
            ? $flights->total()
            : count($flights);
    @endphp

    <div class="pb-2">
        <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
            <span>Admin Panel</span>
            <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
            <span class="text-slate-500">Flights & Price</span>
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Kelola Jadwal & Harga</h1>
        <p class="text-xs text-slate-400 mt-0.5">Rilis jadwal penerbangan baru, atur konfigurasi kelas, dan modifikasi kluster harga tiket.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 flex items-center gap-2 shadow-xs">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-xl text-xs font-bold border border-red-200/80 shadow-xs">
            <div class="flex items-center gap-2 mb-1.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-500 shrink-0"></i>
                <span>Gagal memproses permintaan. Periksa kesalahan berikut:</span>
            </div>
            <ul class="list-disc list-inside font-semibold text-red-700/90 pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH JADWAL -->
    <div id="formCard" class="bg-white border border-slate-100 rounded-2xl p-6 shadow-sm transition-all duration-300">
        <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
            <i data-lucide="plus-circle" class="w-4 h-4 text-red-500"></i>
            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Terbitkan Jadwal & Harga Baru</h2>
        </div>

        <form action="{{ route('admin.flights.store') }}" method="POST"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 items-start">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="flight-airline" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Maskapai</label>
                <div class="relative flex items-center">
                    <select id="flight-airline" name="airline_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airlines as $airline)
                            <option value="{{ $airline->id }}" {{ (string) old('airline_id') === (string) $airline->id ? 'selected' : '' }}>
                                {{ $airline->name }} ({{ $airline->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-number" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nomor Penerbangan</label>
                <input id="flight-number" type="text" name="flight_number" value="{{ old('flight_number') }}"
                    placeholder="Contoh: GA-402" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-class" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Kelas Armada</label>
                <div class="relative flex items-center">
                    <select id="flight-class" name="class"
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        <option value="Ekonomi" {{ old('class') === 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                        <option value="Business" {{ old('class') === 'Business' ? 'selected' : '' }}>Bisnis</option>
                        <option value="First Class" {{ old('class') === 'First Class' ? 'selected' : '' }}>First Class</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-price" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Harga Tiket (IDR)</label>
                <div class="relative flex items-center">
                    <span class="text-xs font-bold text-slate-400 absolute left-3.5 pointer-events-none">Rp</span>
                    <input id="flight-price" type="number" name="price" value="{{ old('price') }}" min="0" step="1"
                        placeholder="1250000" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-9 pr-3.5 text-xs font-extrabold text-slate-900 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-repeat" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Ulangi Selama (Hari)</label>
                <input id="flight-repeat" type="number" name="repeat_days" value="{{ old('repeat_days', 1) }}" min="1" max="60" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-bold text-slate-900 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                <span class="text-[9px] text-slate-400 px-0.5 font-medium">1 = Hanya tanggal terpilih</span>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-dep" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Dari (Asal Rute)</label>
                <div class="relative flex items-center">
                    <select id="flight-dep" name="departure_airport_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ (string) old('departure_airport_id') === (string) $airport->id ? 'selected' : '' }}>
                                {{ $airport->city_name }} ({{ $airport->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-arr" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Ke (Tujuan Rute)</label>
                <div class="relative flex items-center">
                    <select id="flight-arr" name="arrival_airport_id" required
                        class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl pl-3.5 pr-9 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                        @foreach($airports as $airport)
                            <option value="{{ $airport->id }}" {{ (string) old('arrival_airport_id') === (string) $airport->id ? 'selected' : '' }}>
                                {{ $airport->city_name }} ({{ $airport->iata_code }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 absolute right-3 pointer-events-none"></i>
                </div>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-dep-time" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Waktu Berangkat</label>
                <input id="flight-dep-time" type="datetime-local" name="departure_time" value="{{ old('departure_time') }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-arr-time" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Waktu Tiba</label>
                <input id="flight-arr-time" type="datetime-local" name="arrival_time" value="{{ old('arrival_time') }}" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold text-slate-700 outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-plane" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nama Pesawat</label>
                <input id="flight-plane" type="text" name="airplane_name" value="{{ old('airplane_name') }}"
                    placeholder="Contoh: Boeing 737-800" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="flight-seats" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Sisa Kursi</label>
                <input id="flight-seats" type="number" name="available_seats" value="{{ old('available_seats') }}" min="0" step="1"
                    placeholder="60" required
                    class="w-full h-10 bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="md:col-span-1 lg:col-span-4 flex justify-end self-end">
                <button type="submit"
                    class="w-full md:w-auto h-10 bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-6 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer group whitespace-nowrap">
                    <span>Terbitkan Jadwal & Harga</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                </button>
            </div>
        </form>
    </div>

    <!-- DAFTAR JADWAL -->
    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.flights.index', ['tab' => 'active']) }}"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'active' ? 'bg-slate-950 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-600' }}">
                    <i data-lucide="calendar-check" class="w-3.5 h-3.5 {{ $tab === 'active' ? 'text-red-500' : 'text-slate-400' }}"></i>
                    <span>Katalog Aktif</span>
                </a>
                <a href="{{ route('admin.flights.index', ['tab' => 'expired']) }}"
                    class="px-4 py-2 rounded-xl text-xs font-extrabold transition flex items-center gap-1.5 whitespace-nowrap {{ $tab === 'expired' ? 'bg-slate-950 text-white shadow-xs' : 'bg-slate-50 hover:bg-slate-100 text-slate-600' }}">
                    <i data-lucide="history" class="w-3.5 h-3.5 {{ $tab === 'expired' ? 'text-red-500' : 'text-slate-400' }}"></i>
                    <span>Riwayat Kedaluwarsa</span>
                </a>
            </div>
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider bg-slate-50 border border-slate-200/70 px-3 py-1 rounded-full self-start sm:self-auto whitespace-nowrap">
                {{ $totalFlights }} Rute Terjadwal
            </span>
        </div>

        <form action="{{ route('admin.flights.index') }}" method="GET"
            class="px-6 py-3.5 border-b border-slate-100 bg-slate-50/50 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">

            <div class="relative flex items-center">
                <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 pointer-events-none"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="No. penerbangan / kota..."
                    class="w-full h-9 bg-white border border-slate-200 rounded-xl pl-8 pr-3 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="relative flex items-center">
                <select name="filter_airline"
                    class="w-full h-9 bg-white border border-slate-200 rounded-xl pl-3 pr-8 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                    <option value="">Semua Maskapai</option>
                    @foreach($airlines as $airline)
                        <option value="{{ $airline->id }}" {{ (string) request('filter_airline') === (string) $airline->id ? 'selected' : '' }}>
                            {{ $airline->name }}
                        </option>
                    @endforeach
                </select>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3 pointer-events-none"></i>
            </div>

            <div class="relative flex items-center">
                <select name="filter_class"
                    class="w-full h-9 bg-white border border-slate-200 rounded-xl pl-3 pr-8 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                    <option value="">Semua Kelas</option>
                    <option value="Ekonomi" {{ request('filter_class') === 'Ekonomi' ? 'selected' : '' }}>Ekonomi</option>
                    <option value="Bisnis" {{ request('filter_class') === 'Bisnis' ? 'selected' : '' }}>Bisnis</option>
                    <option value="Business" {{ request('filter_class') === 'Business' ? 'selected' : '' }}>Business</option>
                    <option value="First Class" {{ request('filter_class') === 'First Class' ? 'selected' : '' }}>First Class</option>
                </select>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3 pointer-events-none"></i>
            </div>

            <div class="relative flex items-center">
                <select name="filter_status"
                    class="w-full h-9 bg-white border border-slate-200 rounded-xl pl-3 pr-8 text-xs font-semibold outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('filter_status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('filter_status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="archived" {{ request('filter_status') === 'archived' ? 'selected' : '' }}>Arsip</option>
                </select>
                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-slate-400 absolute right-3 pointer-events-none"></i>
            </div>

            <div class="relative flex items-center">
                <input type="date" name="filter_date" value="{{ request('filter_date') }}"
                    class="w-full h-9 bg-white border border-slate-200 rounded-xl px-3 text-xs font-semibold text-slate-600 outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="flex-1 h-9 bg-slate-950 hover:bg-slate-800 text-white font-bold text-xs px-3 rounded-xl transition active:scale-95 shadow-xs flex items-center justify-center gap-1.5 cursor-pointer whitespace-nowrap">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5"></i>
                    <span>Terapkan</span>
                </button>

                @if($hasFlightFilter)
                    <a href="{{ route('admin.flights.index', ['tab' => $tab]) }}"
                        class="h-9 w-9 shrink-0 bg-slate-200/70 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition active:scale-95 flex items-center justify-center cursor-pointer" title="Reset Filter">
                        <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                    </a>
                @endif
            </div>
        </form>

        <x-responsive-table caption="Daftar jadwal penerbangan dan tarif">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                    <th class="py-3.5 px-5 whitespace-nowrap">Maskapai & No</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Rute Penerbangan</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Jadwal (WIB)</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Kelas</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                    <th class="py-3.5 px-4 text-center whitespace-nowrap">Dependensi</th>
                    <th class="py-3.5 px-4 whitespace-nowrap">Harga Bersih</th>
                    <th class="py-3.5 px-5 text-center whitespace-nowrap">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                @forelse($flights as $f)
                    @php
                        $depCount = $f->bookings()->count() + $f->returnBookings()->count();
                        $holdCount = $f->seatHolds()->active()->count();
                        $locked = $f->isLockedByBookings();
                        $statusStyle = match ($f->status) {
                            'active'   => ['cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Aktif'],
                            'inactive' => ['cls' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Nonaktif'],
                            default    => ['cls' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Arsip'],
                        };
                    @endphp
                    <tr class="hover:bg-slate-50/50 transition duration-150 {{ $tab === 'expired' ? 'opacity-70 bg-slate-50/30' : '' }}">
                        <td class="py-4 px-5 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if($f->airline?->logo_path)
                                    <div class="w-10 h-10 bg-white border border-slate-200/70 rounded-xl p-1.5 flex items-center justify-center shrink-0 shadow-2xs">
                                        <img src="{{ asset('storage/' . $f->airline->logo_path) }}" alt="{{ $f->airline->name }}"
                                            class="w-full h-full object-contain">
                                    </div>
                                @else
                                    <div class="w-10 h-10 bg-slate-100 border border-slate-200 rounded-xl flex items-center justify-center shrink-0 text-slate-400">
                                        <i data-lucide="plane" class="w-4 h-4"></i>
                                    </div>
                                @endif
                                <div>
                                    <span class="block font-bold text-slate-900 text-xs sm:text-sm tracking-tight">{{ $f->airline?->name ?? '-' }}</span>
                                    <span class="bg-red-50 border border-red-100 text-red-500 font-extrabold font-mono text-[10px] px-2 py-0.5 rounded mt-0.5 inline-block">{{ $f->flight_number }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="flex items-center gap-1.5 text-xs sm:text-sm font-extrabold text-slate-900 font-mono">
                                <span>{{ $f->departureAirport?->iata_code ?? '?' }}</span>
                                <i data-lucide="arrow-right" class="w-3 h-3 text-slate-400"></i>
                                <span>{{ $f->arrivalAirport?->iata_code ?? '?' }}</span>
                            </div>
                            <span class="block text-[10px] font-medium text-slate-400 mt-0.5 tracking-tight">
                                {{ $f->departureAirport?->city_name ?? '-' }} ke {{ $f->arrivalAirport?->city_name ?? '-' }}
                            </span>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <div class="flex flex-col gap-1 text-slate-700 font-semibold">
                                <div class="flex items-center gap-1.5">
                                    <i data-lucide="plane-takeoff" class="w-3.5 h-3.5 text-slate-400 shrink-0"></i>
                                    <span>{{ \Carbon\Carbon::parse($f->departure_time)->format('d M Y, H:i') }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 text-slate-400 font-medium text-[11px]">
                                    <i data-lucide="plane-landing" class="w-3.5 h-3.5 text-slate-300 shrink-0"></i>
                                    <span>{{ \Carbon\Carbon::parse($f->arrival_time)->format('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="bg-slate-100 text-slate-700 border border-slate-200/70 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-wider">
                                {{ $f->class }}
                            </span>
                        </td>
                        <td class="py-4 px-4 whitespace-nowrap">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[9px] font-bold uppercase tracking-wider {{ $statusStyle['cls'] }}">
                                {{ $statusStyle['label'] }}
                            </span>
                        </td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            <span class="font-mono font-bold text-slate-700">{{ $depCount }}</span>
                            <span class="text-[9px] text-slate-400 block">booking / {{ $holdCount }} hold</span>
                        </td>
                        <td class="py-4 px-4 font-extrabold text-slate-900 font-mono text-xs sm:text-sm tracking-tight whitespace-nowrap">
                            <span class="text-slate-400 text-[10px] font-sans font-normal mr-0.5">IDR</span>{{ number_format($f->price, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-5 text-center whitespace-nowrap">
                            <div class="flex items-center justify-center gap-1.5">
                                <button type="button"
                                    data-action="duplicate"
                                    data-id="{{ $f->id }}"
                                    data-airline="{{ $f->airline_id }}"
                                    data-number="{{ $f->flight_number }}"
                                    data-class="{{ $f->class }}"
                                    data-price="{{ (int) $f->price }}"
                                    data-dep="{{ $f->departure_airport_id }}"
                                    data-arr="{{ $f->arrival_airport_id }}"
                                    data-plane="{{ $f->airplane_name }}"
                                    data-seats="{{ $f->available_seats }}"
                                    class="inline-flex items-center bg-white hover:bg-emerald-50 border border-slate-200 hover:border-emerald-500 text-slate-700 hover:text-emerald-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Duplikat ke form atas">
                                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                                </button>

                                <a href="{{ route('admin.flights.edit', $f->id) }}"
                                    class="inline-flex items-center bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[10px] font-bold px-3 py-1.5 rounded-xl transition active:scale-95 shadow-xs" title="Edit">
                                    Edit
                                </a>

                                @if(!$locked)
                                    @if($f->status === 'archived' || $f->status === 'inactive')
                                        <form action="{{ route('admin.flights.pulihkan', $f->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="pulihkan" data-id="{{ $f->id }}"
                                                class="inline-flex items-center bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Pulihkan">
                                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.flights.nonaktifkan', $f->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="nonaktifkan" data-id="{{ $f->id }}"
                                                class="inline-flex items-center bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Nonaktifkan">
                                                <i data-lucide="pause" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.flights.arsipkan', $f->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="arsipkan" data-id="{{ $f->id }}"
                                                class="inline-flex items-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Arsipkan">
                                                <i data-lucide="archive" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form id="delete-form-{{ $f->id }}" action="{{ route('admin.flights.destroy', $f->id) }}" method="POST" class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    <button type="button" data-action="hapus" data-id="{{ $f->id }}" data-name="{{ $f->flight_number }}"
                                        class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-[10px] font-bold p-2 rounded-xl transition-all duration-200 active:scale-95 shadow-xs cursor-pointer" title="Hapus">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                    </button>
                                @else
                                    <button type="button" disabled
                                        class="inline-flex items-center bg-slate-100 border border-slate-200 text-slate-300 text-[10px] font-bold p-2 rounded-xl cursor-not-allowed" title="Terkunci (memiliki booking/hold aktif)">
                                        <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-slate-400 font-semibold">
                            <div class="flex flex-col items-center justify-center gap-2">
                                <i data-lucide="{{ $hasFlightFilter ? 'search-x' : 'package-open' }}" class="w-6 h-6 text-slate-300"></i>
                                <span>{{ $hasFlightFilter ? 'Tidak ada jadwal penerbangan yang cocok dengan filter.' : 'Belum ada jadwal penerbangan pada kategori ini.' }}</span>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </x-responsive-table>

        @if($flights instanceof \Illuminate\Pagination\LengthAwarePaginator && $flights->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-white">
                {{ $flights->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL HAPUS -->
    <div id="deleteModal" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle"
        class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" onclick="closeDeleteModal()"></div>

        <div class="bg-white border border-slate-100 rounded-2xl w-full max-w-md p-6 shadow-xl relative z-10 transform scale-95 transition-all duration-200 flex flex-col gap-4">
            <div class="flex items-start gap-3.5">
                <div class="bg-red-50 border border-red-100 text-red-500 p-2.5 rounded-xl shrink-0">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 id="deleteModalTitle" class="text-sm font-extrabold text-slate-900 tracking-tight">Hapus Jadwal Penerbangan</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin menghapus jadwal penerbangan <span id="modalFlightNumber" class="font-bold text-slate-900"></span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 mt-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeDeleteModal()"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Batalkan
                </button>
                <button type="button" id="confirmDeleteBtn"
                    class="bg-red-500 hover:bg-red-600 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition active:scale-95 cursor-pointer">
                    Ya, Hapus Jadwal
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            let activeFormId = null;

            document.querySelectorAll('button[data-action]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const action = btn.getAttribute('data-action');
                    const id = btn.getAttribute('data-id');
                    const name = btn.getAttribute('data-name') || '';
                    const form = btn.closest('form');

                    if (action === 'duplicate') {
                        duplicateFlightFromButton(btn);
                        return;
                    }

                    if (action === 'hapus') {
                        activeFormId = 'delete-form-' + id;
                        document.getElementById('modalFlightNumber').innerText = name;
                        const modal = document.getElementById('deleteModal');
                        modal.classList.remove('hidden');
                        setTimeout(function () {
                            modal.querySelector('.transform').classList.remove('scale-95');
                            modal.querySelector('.transform').classList.add('scale-100');
                        }, 10);
                        return;
                    }

                    if (form) {
                        form.submit();
                    }
                });
            });

            function duplicateFlightFromButton(btn) {
                window.scrollTo({ top: 0, behavior: 'smooth' });

                document.querySelector('select[name="airline_id"]').value = btn.getAttribute('data-airline');
                document.querySelector('input[name="flight_number"]').value = btn.getAttribute('data-number');
                document.querySelector('select[name="class"]').value = btn.getAttribute('data-class');
                document.querySelector('input[name="price"]').value = btn.getAttribute('data-price');
                document.querySelector('select[name="departure_airport_id"]').value = btn.getAttribute('data-dep');
                document.querySelector('select[name="arrival_airport_id"]').value = btn.getAttribute('data-arr');
                document.querySelector('input[name="airplane_name"]').value = btn.getAttribute('data-plane');
                document.querySelector('input[name="available_seats"]').value = btn.getAttribute('data-seats');

                document.querySelector('input[name="repeat_days"]').value = 1;
                document.querySelector('input[name="departure_time"]').value = '';
                document.querySelector('input[name="arrival_time"]').value = '';
                document.querySelector('input[name="departure_time"]').focus();

                const formCard = document.getElementById('formCard');
                formCard.classList.add('ring-4', 'ring-emerald-400/50', 'bg-emerald-50/10');
                setTimeout(() => {
                    formCard.classList.remove('ring-4', 'ring-emerald-400/50', 'bg-emerald-50/10');
                }, 1500);
            }

            function closeDeleteModal() {
                const modal = document.getElementById('deleteModal');
                modal.querySelector('.transform').classList.remove('scale-100');
                modal.querySelector('.transform').classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    activeFormId = null;
                }, 150);
            }

            document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
                const form = activeFormId ? document.getElementById(activeFormId) : null;
                if (form) {
                    form.submit();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !document.getElementById('deleteModal').classList.contains('hidden')) {
                    closeDeleteModal();
                }
            });
        </script>
    @endpush
</x-layouts.admin>