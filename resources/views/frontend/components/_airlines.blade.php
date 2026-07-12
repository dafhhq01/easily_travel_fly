<!-- ============================================ -->
<!-- SECTION MASKAPAI REKANAN (DATABASE DRIVEN)   -->
<!-- ============================================ -->
<section id="section-maskapai" class="w-full py-16 bg-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="max-w-3xl mx-auto text-center mb-12">
            <span
                class="px-3 py-1 md:px-4 md:py-1.5 rounded-full bg-red-500/10 text-red-400 text-[10px] md:text-xs font-bold border border-red-500/20 mb-4 inline-block tracking-wider uppercase">
                Maskapai Rekanan
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white mb-4">
                Terhubung dengan <span class="text-red-500">Maskapai Terbaik</span>
            </h2>
            <p class="text-sm md:text-base text-slate-400 font-normal">
                Kami bekerja sama dengan maskapai terpercaya untuk menjamin kenyamanan perjalanan Anda.
            </p>
        </div>

        <!-- GRID MASKAPAI -->
        <div id="airlines-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4">

            @foreach($airlines as $airline)
                <div
                    class="group bg-slate-800/50 border border-slate-700/50 rounded-xl p-4 flex flex-col items-center justify-center transition-all duration-300 hover:bg-slate-800 hover:border-red-500/50 hover:shadow-lg hover:shadow-red-500/10 cursor-pointer">
                    <div class="w-full aspect-[3/2] flex items-center justify-center p-2">
                        <!-- Perhatikan penambahan 'storage/' di depan $airline->logo_path -->
                        <img src="{{ asset('storage/' . $airline->logo_path) }}" alt="{{ $airline->name }}"
                            class="max-h-12 w-full object-contain"
                            onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">

                        <!-- Fallback jika gambar error/tidak ditemukan -->
                        <span class="hidden text-[10px] text-slate-500 text-center">{{ $airline->name }}</span>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</section>