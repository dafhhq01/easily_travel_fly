<x-layouts.admin title="Edit Bandara #{{ $airport->iata_code }} — Admin">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Airports</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Edit #{{ $airport->iata_code }}</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Edit Data Bandara</h1>
            <p class="text-xs text-slate-400 mt-0.5">Perbarui nama bandara, kode IATA, kota, atau negara yang terdaftar.</p>
        </div>

        <a href="{{ route('admin.airports.index', ['tab' => $airport->status]) }}"
            class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition active:scale-95 shadow-xs self-start sm:self-auto">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Daftar Bandara</span>
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-6 md:p-8 shadow-sm max-w-2xl">
        <div class="flex items-center gap-2 mb-6 pb-3 border-b border-b-slate-100">
            <i data-lucide="edit-3" class="w-4 h-4 text-red-500"></i>
            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Formulir Pembaruan Bandara</h2>
        </div>

        @if($errors->any())
            <div class="bg-red-50 text-red-700 p-3.5 rounded-xl text-xs font-bold border border-red-200/60 mb-5">
                <ul class="list-disc list-inside pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.airports.update', $airport->id) }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Bandara</label>
                <input type="text" name="airport_name" value="{{ old('airport_name', $airport->airport_name) }}" required
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kode IATA</label>
                <input type="text" name="iata_code" value="{{ old('iata_code', $airport->iata_code) }}" required
                    maxlength="5"
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Kota</label>
                <input type="text" name="city_name" value="{{ old('city_name', $airport->city_name) }}" required
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Negara</label>
                <input type="text" name="country" value="{{ old('country', $airport->country) }}" required
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex items-center justify-end gap-2.5 mt-2 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.airports.index', ['tab' => $airport->status]) }}"
                    class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Batal
                </a>
                <button type="submit"
                    class="bg-slate-950 hover:bg-red-500 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 cursor-pointer">
                    <span>Simpan Perubahan</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </button>
            </div>
        </form>
    </div>

</x-layouts.admin>
