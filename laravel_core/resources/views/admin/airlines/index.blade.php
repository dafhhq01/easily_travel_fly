<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Maskapai — Admin</title>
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
        }

        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 20px;
        }
    </style>
</head>

<body class="text-slate-900 antialiased min-h-screen flex flex-col">

    @include('admin.header')

    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 flex flex-col gap-6">

        <div class="pb-2">
            <div class="flex items-center gap-2 text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                <span>Admin Panel</span>
                <i data-lucide="chevron-right" class="w-3 h-3 text-slate-300"></i>
                <span class="text-slate-500">Airlines</span>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 mt-1">Kelola Data Maskapai</h1>
            <p class="text-xs text-slate-400 mt-0.5">Tambahkan maskapai baru atau perbarui katalog armada penerbangan
                yang tersedia.</p>
        </div>

        <!-- FORM TAMBAH MASKAPAI -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

            <div class="bg-white border border-slate-100 rounded-2xl p-6 shadow-xs lg:sticky lg:top-24">
                <div class="flex items-center gap-2 mb-5 pb-3 border-b border-slate-100">
                    <i data-lucide="plus-circle" class="w-4 h-4 text-red-500"></i>
                    <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Tambah Maskapai</h2>
                </div>

                @if(session('success'))
                    <div class="bg-emerald-50 text-emerald-700 p-3.5 rounded-xl text-xs font-bold border border-emerald-200/60 mb-4 flex items-center gap-2">
                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif
                @if($errors->any())
                    <div class="bg-red-50 text-red-700 p-3.5 rounded-xl text-xs font-bold border border-red-200/60 mb-4">
                        <ul class="list-disc list-inside pl-4 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.airlines.store') }}" method="POST" enctype="multipart/form-data"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Nama
                            Maskapai</label>
                        <input type="text" name="name" placeholder="Contoh: Garuda Indonesia" required
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Kode
                            IATA</label>
                        <input type="text" name="iata_code" placeholder="Contoh: GA" required maxlength="5"
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-bold font-mono outline-none hover:bg-slate-100/50 focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition uppercase">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1">Logo
                            Maskapai</label>
                        <input type="file" name="logo" required accept=".jpg,.jpeg,.png,.webp"
                            class="w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2 text-xs font-semibold file:mr-4 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-bold file:bg-slate-950 file:text-white file:cursor-pointer hover:file:bg-slate-800 transition outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5">
                        <p class="text-[10px] text-slate-400 px-1">Format PNG, JPG, atau WEBP. Maks 2MB.</p>
                    </div>

                    <button type="submit"
                        class="w-full bg-slate-950 hover:bg-red-500 text-white font-bold text-xs py-3 rounded-xl transition-all duration-200 active:scale-95 shadow-sm flex items-center justify-center gap-2 mt-2 cursor-pointer group">
                        <span>Simpan Maskapai</span>
                        <i data-lucide="arrow-right" class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform"></i>
                    </button>
                </form>
            </div>

            <!-- DAFTAR MASKAPAI -->
            <div class="lg:col-span-2 bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">

                <!-- TAB STATUS & FILTER -->
                <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/40 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <i data-lucide="database" class="w-4 h-4 text-slate-400"></i>
                        <h2 class="text-sm font-extrabold text-slate-900 tracking-tight">Database Maskapai</h2>
                    </div>

                    <div class="flex gap-1">
                        <a href="{{ route('admin.airlines.index', ['tab' => 'active']) }}"
                            class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition {{ $tab === 'active' ? 'bg-slate-950 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">Aktif</a>
                        <a href="{{ route('admin.airlines.index', ['tab' => 'inactive']) }}"
                            class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition {{ $tab === 'inactive' ? 'bg-slate-950 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">Nonaktif</a>
                        <a href="{{ route('admin.airlines.index', ['tab' => 'archived']) }}"
                            class="px-3 py-1.5 rounded-xl text-xs font-extrabold transition {{ $tab === 'archived' ? 'bg-slate-950 text-white' : 'bg-white text-slate-600 border border-slate-200' }}">Arsip</a>
                    </div>

                    <form method="GET" action="{{ route('admin.airlines.index') }}"
                        class="flex items-center gap-2 ml-auto sm:ml-0">
                        <input type="hidden" name="tab" value="{{ $tab }}">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama atau kode IATA..."
                            class="w-48 sm:w-64 bg-white border border-slate-200 rounded-xl pl-3.5 py-1.5 text-xs outline-none focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition">
                        <button type="submit"
                            class="bg-slate-950 hover:bg-slate-800 text-white text-xs font-bold px-3 py-1.5 rounded-xl transition active:scale-95">Cari</button>
                        @if(request('search'))
                            <a href="{{ route('admin.airlines.index', ['tab' => $tab]) }}"
                                class="text-slate-500 hover:text-slate-700 text-xs underline">Reset</a>
                        @endif
                    </form>

                    <span
                        class="text-[10px] font-bold text-slate-400 uppercase tracking-wider bg-slate-50 border border-slate-100 px-2.5 py-1 rounded-full self-start sm:self-auto">
                        {{ $airlines->total() }} Armada
                    </span>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr
                                class="border-b border-slate-100 bg-slate-50 text-slate-500 font-bold uppercase tracking-wider text-[10px]">
                                <th class="py-4 px-6">Nama Maskapai</th>
                                <th class="py-4 px-6">Kode IATA</th>
                                <th class="py-4 px-6">Status</th>
                                <th class="py-4 px-6 text-center">Dependensi</th>
                                <th class="py-4 px-6 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                            @foreach($airlines as $a)
                                <?php
                                $depends = $a->flights()->count();
                                $canDelete = $depends === 0;
                                $isArchived = $a->status === 'archived';
                                $isInactive = $a->status === 'inactive';
                                ?>
                                <tr class="hover:bg-slate-50/50 transition duration-150 {{ $a->status !== 'active' ? 'opacity-80' : '' }}">
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            @if($a->logo_path)
                                                <div class="w-10 h-10 bg-white border border-slate-200/70 rounded-xl p-1.5 flex items-center justify-center shrink-0 shadow-2xs">
                                                    <img src="{{ asset('storage/' . $a->logo_path) }}" alt="{{ $a->name }}"
                                                        class="w-full h-full object-contain">
                                                </div>
                                            @else
                                                <div class="w-10 h-10 bg-slate-100 border border-slate-200 rounded-xl flex items-center justify-center shrink-0 text-slate-400">
                                                    <i data-lucide="plane" class="w-4 h-4"></i>
                                                </div>
                                            @endif
                                            <span class="font-bold text-slate-900 text-sm tracking-tight">{{ $a->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="bg-red-50 border border-red-100/60 text-red-500 font-extrabold font-mono text-[11px] px-2.5 py-1 rounded-md tracking-wider">
                                            {{ $a->iata_code }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider
                                            {{ $a->status === 'active' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : ($a->status === 'inactive' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-700 border-slate-200') }}">
                                            {{ ucfirst($a->status) }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="font-mono text-slate-500">{{ $depends }}</span>
                                        <span class="text-[9px] text-slate-400 block">penerbangan</span>
                                    </td>
                                    <td class="py-4 px-6 text-center">
                                        <div class="flex items-center justify-center gap-1">
                                            <a href="{{ route('admin.airlines.edit', $a->id) }}"
                                                class="inline-flex items-center bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Edit">
                                                <i data-lucide="edit-2" class="w-3 h-3"></i>
                                            </a>

                                            @if(!$isArchived)
                                                <form action="{{ route('admin.airlines.arsipkan', $a->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="arsipkan" data-id="{{ $a->id }}" data-name="{{ $a->name }}"
                                                        class="inline-flex items-center bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Arsipkan">
                                                        <i data-lucide="archive" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($isInactive || $isArchived)
                                                <form action="{{ route('admin.airlines.pulihkan', $a->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="pulihkan" data-id="{{ $a->id }}"
                                                        class="inline-flex items-center bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Pulihkan">
                                                        <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('admin.airlines.nonaktifkan', $a->id) }}" method="POST" style="display:inline">
                                                    @csrf
                                                    <button type="button" data-action="nonaktifkan" data-id="{{ $a->id }}"
                                                        class="inline-flex items-center bg-slate-100 hover:bg-slate-200 border border-slate-200 text-slate-700 text-[10px] font-bold px-2.5 py-1 rounded-xl transition active:scale-95 shadow-xs" title="Nonaktifkan">
                                                        <i data-lucide="pause" class="w-3 h-3"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($canDelete)
                                                <button type="button" data-action="hapus" data-id="{{ $a->id }}" data-name="{{ $a->name }}"
                                                    class="inline-flex items-center bg-white hover:bg-red-500 border border-slate-200 hover:border-red-500 text-slate-700 hover:text-white text-[10px] font-bold px-2.5 py-1 rounded-xl transition-all duration-200 active:scale-95 shadow-xs cursor-pointer" title="Hapus">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            @else
                                                <button type="button" disabled
                                                    class="inline-flex items-center bg-slate-100 border border-slate-200 text-slate-400 text-[10px] font-bold px-2.5 py-1 rounded-xl" title="Tidak dapat dihapus (memiliki penerbangan)">
                                                    <i data-lucide="trash-2" class="w-3 h-3"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @if($airlines->total() == 0)
                                <tr>
                                    <td colspan="5" class="text-center py-12 text-slate-400 font-semibold">
                                        <div class="flex flex-col items-center justify-center gap-2">
                                            <i data-lucide="package-open" class="w-6 h-6 text-slate-300"></i>
                                            <span>Belum ada data maskapai terdaftar.</span>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                @if($airlines instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="px-6 py-4 border-t border-slate-100 bg-white">
                        {{ $airlines->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>

    <!-- MODAL HAPUS (data-* attribute, bebas dari interpolasi nama dinamis ke JS) -->
    <div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center px-4">
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs transition-opacity" onclick="closeDeleteModal()"></div>

        <div class="bg-white border border-slate-100 rounded-2xl w-full max-w-md p-6 shadow-xl relative z-10 transform scale-95 transition-all duration-200 flex flex-col gap-4">
            <div class="flex items-start gap-3.5">
                <div class="bg-red-50 border border-red-100 text-red-500 p-2.5 rounded-xl">
                    <i data-lucide="alert-triangle" class="w-5 h-5"></i>
                </div>
                <div class="flex flex-col gap-1">
                    <h3 class="text-sm font-extrabold text-slate-900 tracking-tight">Hapus Data Maskapai</h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Apakah Anda yakin ingin menghapus maskapai <span id="modalAirlineName" class="font-bold text-slate-900"></span>? Tindakan ini tidak dapat dibatalkan.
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

    <script>
        lucide.createIcons();

        let activeFormId = null;

        // Tombol aksi menggunakan data-* attribute (hindari interpolasi string nama dinamis ke JavaScript).
        document.querySelectorAll('button[data-action]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var action = btn.getAttribute('data-action');
                var id = btn.getAttribute('data-id');
                var name = btn.getAttribute('data-name') || '';
                var form = btn.closest('form');

                if (action === 'hapus') {
                    activeFormId = 'delete-form-' + id;
                    document.getElementById('modalAirlineName').innerText = name;
                    var modal = document.getElementById('deleteModal');
                    modal.classList.remove('hidden');
                    setTimeout(function () {
                        modal.querySelector('.transform').classList.remove('scale-95');
                        modal.querySelector('.transform').classList.add('scale-100');
                    }, 10);
                    return;
                }

                // Arsipkan / Nonaktifkan / Pulihkan: submit form terkait
                if (form) {
                    form.submit();
                }
            });
        });

        function closeDeleteModal() {
            var modal = document.getElementById('deleteModal');
            modal.querySelector('.transform').classList.remove('scale-100');
            modal.querySelector('.transform').classList.add('scale-95');
            setTimeout(function () {
                modal.classList.add('hidden');
                activeFormId = null;
            }, 150);
        }

        document.getElementById('confirmDeleteBtn').addEventListener('click', function () {
            if (activeFormId) {
                document.getElementById(activeFormId).submit();
            }
        });
    </script>
</body>

</html>
