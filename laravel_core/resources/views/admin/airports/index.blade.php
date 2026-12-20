<x-layouts.admin title="Kelola Bandara — Admin">

    <div class="pb-2">
        <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
            <span>Admin Panel</span>
            <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
            <span class="text-slate-500">Airports</span>
        </div>
        <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Kelola Data Bandara</h1>
        <p class="text-xs text-slate-400 mt-0.5">Tambahkan titik simpul bandara baru atau kelola daftar pangkalan udara yang terdaftar.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 flex items-center gap-2 shadow-xs">
            <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 text-red-700 p-3.5 rounded-xl text-xs font-bold border border-red-200/60 shadow-xs">
            <ul class="list-disc list-inside pl-2 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- FORM TAMBAH BANDARA -->
        <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-xs lg:sticky lg:top-24">
            <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                <i data-lucide="plus-circle" class="w-4 h-4 text-red-500"></i>
                <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Tambah Bandara</h2>
            </div>

            <form action="{{ route('admin.airports.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="airport-name" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nama Bandara</label>
                    <input id="airport-name" type="text" name="airport_name" value="{{ old('airport_name') }}"
                        placeholder="Contoh: Soekarno-Hatta International" required
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="airport-iata" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Kode IATA</label>
                    <input id="airport-iata" type="text" name="iata_code" value="{{ old('iata_code') }}"
                        placeholder="Contoh: CGK" required maxlength="5"
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase tracking-wider">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="airport-city" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Nama Kota</label>
                    <input id="airport-city" type="text" name="city_name" value="{{ old('city_name') }}"
                        placeholder="Contoh: Jakarta" required
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="airport-country" class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-0.5">Negara</label>
                    <input id="airport-country" type="text" name="country" value="{{ old('country', 'Indonesia') }}"
                        placeholder="Contoh: Indonesia, Singapura" required
                        class="w-full bg-slate-50 border border-slate-200/80 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                </div>

                <button type="submit"
                    class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-3 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 mt-2 cursor-pointer group">
                    <span>Simpan Bandara</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                </button>
            </form>
        </div>

        <!-- DAFTAR BANDARA -->
        <div class="lg:col-span-2 bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

            <!-- BARIS 1: JUDUL & JUMLAH -->
            <div class="px-6 py-4 border-b border-slate-100 bg-white flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <i data-lucide="database" class="w-4 h-4 text-slate-400 shrink-0"></i>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight whitespace-nowrap">Database Bandara</h2>
                </div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider bg-slate-50 border border-slate-200/70 px-3 py-1 rounded-full whitespace-nowrap shrink-0">
                    {{ $airports->total() }} Bandara
                </span>
            </div>

            <!-- BARIS 2: TAB STATUS & PENCARIAN -->
            <div class="px-6 py-3 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-1.5 shrink-0">
                    <a href="{{ route('admin.airports.index', ['tab' => 'active']) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $tab === 'active' ? 'bg-slate-950 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">Aktif</a>
                    <a href="{{ route('admin.airports.index', ['tab' => 'inactive']) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $tab === 'inactive' ? 'bg-slate-950 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">Nonaktif</a>
                    <a href="{{ route('admin.airports.index', ['tab' => 'archived']) }}"
                        class="px-3 py-1.5 rounded-xl text-xs font-bold transition whitespace-nowrap {{ $tab === 'archived' ? 'bg-slate-950 text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-100' }}">Arsip</a>
                </div>

                <form method="GET" action="{{ route('admin.airports.index') }}"
                    class="flex items-center gap-2 w-full sm:w-auto">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="relative flex-1 sm:w-56">
                        <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau IATA..."
                            class="w-full h-9 bg-white border border-slate-200 rounded-xl pl-8 pr-3 text-xs font-medium outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                    </div>
                    <button type="submit"
                        class="h-9 bg-slate-950 hover:bg-slate-800 text-white text-xs font-bold px-3.5 rounded-xl transition active:scale-95 cursor-pointer whitespace-nowrap">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('admin.airports.index', ['tab' => $tab]) }}"
                            class="h-9 inline-flex items-center justify-center bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold px-3 rounded-xl transition whitespace-nowrap">Reset</a>
                    @endif
                </form>
            </div>

            <x-responsive-table caption="Daftar bandara berdasarkan status">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                        <th class="py-3.5 px-5 whitespace-nowrap">Bandara</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Kota</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Kode IATA</th>
                        <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
                        <th class="py-3.5 px-4 text-center whitespace-nowrap">Dependensi</th>
                        <th class="py-3.5 px-5 text-center whitespace-nowrap">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                    @forelse($airports as $ap)
                        @php
                            $dep = $ap->departureFlights()->count();
                            $arr = $ap->arrivalFlights()->count();
                            $depends = $dep + $arr;
                            $canDelete = $depends === 0;
                            $isArchived = $ap->status === 'archived';
                            $isInactive = $ap->status === 'inactive';
                            $statusStyle = match ($ap->status) {
                                'active'   => ['cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'label' => 'Aktif'],
                                'inactive' => ['cls' => 'bg-amber-50 text-amber-700 border-amber-200', 'label' => 'Nonaktif'],
                                default    => ['cls' => 'bg-slate-100 text-slate-600 border-slate-200', 'label' => 'Arsip'],
                            };
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition duration-150 {{ $ap->status !== 'active' ? 'opacity-80' : '' }}">
                            <td class="py-4 px-5 min-w-[160px] font-bold text-slate-900 text-xs sm:text-sm tracking-tight leading-snug">
                                {{ $ap->airport_name }}
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-semibold whitespace-nowrap">
                                {{ $ap->city_name }}, <span class="text-slate-400 font-normal">{{ $ap->country }}</span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="bg-blue-50 border border-blue-100 text-blue-600 font-extrabold font-mono text-[11px] px-2.5 py-1 rounded-md tracking-wider uppercase">
                                    {{ $ap->iata_code }}
                                </span>
                            </td>
                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[9px] font-bold uppercase tracking-wider {{ $statusStyle['cls'] }}">
                                    {{ $statusStyle['label'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center whitespace-nowrap">
                                <span class="font-mono font-bold text-slate-700">{{ number_format($depends, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-slate-400 block">penerbangan</span>
                            </td>
                            <td class="py-4 px-5 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.airports.edit', $ap->id) }}"
                                        class="inline-flex items-center bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs" title="Edit">
                                        <i data-lucide="edit-2" class="w-3.5 h-3.5"></i>
                                    </a>

                                    @if(!$isArchived)
                                        <form action="{{ route('admin.airports.arsipkan', $ap->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="arsipkan" data-id="{{ $ap->id }}" data-name="{{ $ap->airport_name }}"
                                                class="inline-flex items-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Arsipkan">
                                                <i data-lucide="archive" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($isInactive || $isArchived)
                                        <form action="{{ route('admin.airports.pulihkan', $ap->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="pulihkan" data-id="{{ $ap->id }}"
                                                class="inline-flex items-center bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Pulihkan">
                                                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.airports.nonaktifkan', $ap->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="button" data-action="nonaktifkan" data-id="{{ $ap->id }}"
                                                class="inline-flex items-center bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 text-[10px] font-bold p-2 rounded-xl transition active:scale-95 shadow-xs cursor-pointer" title="Nonaktifkan">
                                                <i data-lucide="pause" class="w-3.5 h-3.5"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if($canDelete)
                                        <form id="delete-form-{{ $ap->id }}" action="{{ route('admin.airports.destroy', $ap->id) }}" method="POST" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <button type="button" data-action="hapus" data-id="{{ $ap->id }}" data-name="{{ $ap->airport_name }}"
                                            class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-[10px] font-bold p-2 rounded-xl transition-all duration-200 active:scale-95 shadow-xs cursor-pointer" title="Hapus">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @else
                                        <button type="button" disabled
                                            class="inline-flex items-center bg-slate-100 border border-slate-200 text-slate-300 text-[10px] font-bold p-2 rounded-xl cursor-not-allowed" title="Tidak dapat dihapus (memiliki penerbangan)">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400 font-semibold">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <i data-lucide="{{ request('search') ? 'search-x' : 'package-open' }}" class="w-6 h-6 text-slate-300"></i>
                                    <span>{{ request('search') ? 'Tidak ada bandara yang cocok dengan pencarian.' : 'Belum ada data bandara pada tab ini.' }}</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-responsive-table>

            @if($airports instanceof \Illuminate\Pagination\LengthAwarePaginator && $airports->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-white">
                    {{ $airports->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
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
                    <h3 id="deleteModalTitle" class="text-sm font-extrabold text-slate-900 tracking-tight">Hapus Data Bandara</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin menghapus bandara <span id="modalAirportName" class="font-bold text-slate-900"></span>? Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2.5 mt-2 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeDeleteModal()" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs px-4 py-2.5 rounded-xl transition cursor-pointer">
                    Batalkan
                </button>
                <button type="button" id="confirmDeleteBtn" class="bg-red-500 hover:bg-red-600 text-white font-bold text-xs px-4 py-2.5 rounded-xl shadow-xs transition active:scale-95 cursor-pointer">
                    Ya, Hapus Data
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

                    if (action === 'hapus') {
                        activeFormId = 'delete-form-' + id;
                        document.getElementById('modalAirportName').innerText = name;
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

            function closeDeleteModal() {
                const modal = document.getElementById('deleteModal');
                modal.querySelector('.transform').classList.remove('scale-100');
                modal.querySelector('.transform').classList.add('scale-95');
                setTimeout(function () {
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