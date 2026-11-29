<div id="destinationModal"
    class="fixed inset-0 z-[60] flex items-center justify-center bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-all duration-300">

    <!-- Modal Container -->
    <div id="destinationModalContainer"
        class="relative w-full max-w-[360px] mx-4 bg-slate-900 border border-white/10 rounded-2xl p-4 shadow-2xl transform scale-95 transition-all duration-300 flex flex-col max-h-[480px]">

        <!-- Header -->
        <div class="flex justify-between items-center mb-4">
            <h3 id="destinationModalTitle" class="text-white font-bold text-sm">Pilih Kota</h3>
            <button type="button" onclick="closeDestinationModal()"
                class="text-white/50 hover:text-white text-xs flex items-center gap-1 transition-colors">
                Tutup <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Search Input Section -->
        <div class="relative mb-3">
            <i data-lucide="search"
                class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-white/40"></i>
            <input type="text" id="airportSearchInput"
                class="w-full bg-white/5 border border-white/10 text-white text-xs rounded-xl py-2 pl-9 pr-4 focus:outline-none focus:ring-1 focus:ring-red-500 placeholder-white/30 transition-all"
                placeholder="Cari..." autocomplete="off">

            <div id="searchSpinner" class="hidden absolute right-3 top-1/2 transform -translate-y-1/2">
                <div class="w-4 h-4 border-2 border-white/20 border-t-white rounded-full animate-spin"></div>
            </div>
        </div>

        <!-- Results List -->
        <div class="overflow-y-auto flex-1 -mr-2 pr-2 custom-scrollbar">
            <ul id="airportResultsList" class="space-y-0.5">
                <!-- State Awal -->
                <li class="px-4 py-8 text-center text-white/50">
                    <i data-lucide="map-pin" class="w-6 h-6 mx-auto mb-2 opacity-50"></i>
                    <p class="text-xs">Mulai ketik untuk mencari...</p>
                </li>
            </ul>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 10px;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.2);
    }
</style>