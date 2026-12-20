<x-layouts.admin title="Edit Maskapai #{{ $airline->iata_code }} — Admin">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-2">
        <div>
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Airlines</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Edit #{{ $airline->iata_code }}</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Edit Data Maskapai</h1>
            <p class="text-xs text-slate-400 mt-0.5">Perbarui nama, kode IATA, atau logo maskapai yang terdaftar.</p>
        </div>

        <a href="{{ route('admin.airlines.index', ['tab' => $airline->status]) }}"
            class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-xl transition active:scale-95 shadow-xs self-start sm:self-auto">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Daftar Maskapai</span>
        </a>
    </div>

    <div class="bg-white border border-slate-100 rounded-2xl p-6 md:p-8 shadow-sm max-w-2xl">
        <div class="flex items-center gap-2 mb-6 pb-3 border-b border-slate-100">
            <i data-lucide="edit-3" class="w-4 h-4 text-red-500"></i>
            <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Formulir Pembaruan Maskapai</h2>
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

        <form action="{{ route('admin.airlines.update', $airline->id) }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-4">
            @csrf
            @method('PUT')

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama Maskapai</label>
                <input type="text" name="name" value="{{ old('name', $airline->name) }}" required
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kode IATA</label>
                <input type="text" name="iata_code" value="{{ old('iata_code', $airline->iata_code) }}" required
                    maxlength="5"
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Logo Maskapai</label>
                @if($airline->logo_path)
                    <div class="flex items-center gap-3 mb-1">
                        <div class="w-14 h-14 bg-white border border-slate-200/70 rounded-xl p-1.5 flex items-center justify-center shrink-0 shadow-2xs">
                            <img src="{{ asset('storage/' . $airline->logo_path) }}" alt="{{ $airline->name }}"
                                class="w-full h-full object-contain">
                        </div>
                        <span class="text-[11px] text-slate-400">Logo saat ini. Unggah file baru untuk mengganti.</span>
                    </div>
                @endif
                <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp"
                    class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5">
                <p class="text-[10px] text-slate-400 px-1">Format PNG, JPG, atau WEBP. Maks 2MB. Kosongkan jika tidak
                    ingin mengganti logo.</p>
            </div>

            <div class="flex items-center justify-end gap-2.5 mt-2 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.airlines.index', ['tab' => $airline->status]) }}"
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
