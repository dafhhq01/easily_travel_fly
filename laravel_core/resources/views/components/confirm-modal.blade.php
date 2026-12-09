@props([
    'id' => 'confirm-modal',
    'title' => 'Konfirmasi Tindakan',
    'message' => 'Apakah Anda yakin ingin melanjutkan tindakan ini?',
    'confirmLabel' => 'Ya, Lanjutkan',
    'cancelLabel' => 'Batal',
    'confirmMethod' => 'POST',
    'confirmAction' => null,
    'confirmName' => null,
    'class' => null,
])

@php
    $methodUpper = strtoupper($confirmMethod ?? 'POST');
    $isDelete = $methodUpper === 'DELETE';
@endphp

<!-- Tombol pemicu dilewati melalui slot default, atau dipanggil lewat window.openConfirmModal('{{ $id }}') -->
{{ $slot }}

<!-- Modal konfirmasi (tersembunyi secara default) -->
<div id="{{ $id }}"
    class="confirm-modal fixed inset-0 z-[100] flex items-center justify-center p-4 hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    aria-describedby="{{ $id }}-desc"
    aria-hidden="true">

    <!-- Backdrop (klik di luar untuk menutup) -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"
        onclick="window.closeConfirmModal('{{ $id }}')"></div>

    <div class="bg-white rounded-2xl shadow-2xl overflow-hidden w-full max-w-md transform transition-all scale-95 opacity-0"
        id="{{ $id }}-panel">

        <div class="p-6">
            <div class="flex items-start gap-3">
                <div class="flex-shrink-0 w-10 h-10 rounded-xl bg-red-50 flex items-center justify-center text-red-500">
                    <i data-lucide="circle-alert" class="w-5 h-5"></i>
                </div>
                <div>
                    <h2 id="{{ $id }}-title" class="font-bold text-lg text-slate-900 leading-tight">{{ $title }}</h2>
                    <p id="{{ $id }}-desc" class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $message }}</p>
                </div>
            </div>
        </div>

        <form action="{{ $confirmAction }}" method="POST" class="p-6 bg-slate-50/50 border-t border-slate-100">
            @csrf
            @if ($isDelete)
                @method('DELETE')
            @endif
            @if ($confirmName)
                <input type="hidden" name="{{ $confirmName }}">
            @endif

            <div class="flex gap-2 justify-end">
                <button type="button"
                    onclick="window.closeConfirmModal('{{ $id }}')"
                    class="flex-1 text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs py-2.5 rounded-xl transition shadow-sm">
                    {{ $cancelLabel }}
                </button>
                <button type="submit"
                    class="flex-1 text-center bg-red-500 hover:bg-red-600 text-white font-semibold text-xs py-2.5 rounded-xl transition shadow-sm shadow-red-100">
                    {{ $confirmLabel }}
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        var modalId = '{{ $id }}';
        var modalEl = document.getElementById(modalId);
        var panelEl = document.getElementById(modalId + '-panel');
        var lastTrigger = null;

        if (!modalEl || !panelEl) {
            return;
        }

        window.openConfirmModal = window.openConfirmModal || function (id) {
            var el = document.getElementById(id);
            var p = document.getElementById(id + '-panel');
            if (!el || !p) return;
            lastTrigger = document.activeElement || null;
            el.setAttribute('aria-hidden', 'false');
            el.classList.remove('hidden');
            // Re-render ikon lucide di dalam modal baru
            if (typeof lucide !== 'undefined') { lucide.createIcons(); }
            // Panel animasi masuk
            p.classList.remove('scale-95', 'opacity-0');
            p.classList.add('scale-100', 'opacity-100');
            // Tangkap Escape
            document.addEventListener('keydown', function escHandler(e) {
                if (e.key === 'Escape') {
                    window.closeConfirmModal(id);
                    document.removeEventListener('keydown', escHandler);
                }
            });
            // Fokus ke tombol batal (elemen pertama yang bisa difokus)
            setTimeout(function () {
                var btn = p.querySelector('button[type="button"]');
                if (btn) btn.focus();
            }, 150);
        };

        window.closeConfirmModal = window.closeConfirmModal || function (id) {
            var el = document.getElementById(id);
            var p = document.getElementById(id + '-panel');
            if (!el || !p) return;
            p.classList.remove('scale-100', 'opacity-100');
            p.classList.add('scale-95', 'opacity-0');
            setTimeout(function () {
                el.classList.add('hidden');
                el.setAttribute('aria-hidden', 'true');
                // Kembalikan fokus ke tombol pemicu
                if (lastTrigger && typeof lastTrigger.focus === 'function') {
                    lastTrigger.focus();
                }
                lastTrigger = null;
            }, 150);
        };

        // Tutup saat tombol escape ditekan secara langsung pada elemen ini juga
        modalEl.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                window.closeConfirmModal(modalId);
            }
        });
    })();
</script>
