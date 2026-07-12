<!-- ============================================ -->
<!-- SECTION PROMO SPESIAL (MODERN GRID)          -->
<!-- ============================================ -->
<section id="section-promo" class="w-full py-16 bg-slate-900 border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- HEADER -->
        <div class="max-w-3xl mx-auto text-center mb-14">
            <span
                class="px-3 py-1 md:px-4 md:py-1.5 rounded-full bg-red-500/10 text-red-400 text-[10px] md:text-xs font-bold border border-red-500/20 mb-4 inline-block tracking-wider uppercase">
                Penawaran Terbatas
            </span>
            <h2 class="text-3xl sm:text-4xl font-bold tracking-tight text-white mb-4">
                Promo <span class="text-red-500">Spesial</span> Kami
            </h2>
            <p class="text-sm md:text-base text-slate-400 font-normal">
                Dapatkan penawaran harga terbaik untuk destinasi impian Anda hari ini.
            </p>
        </div>

        <!-- GRID PROMO (Akan otomatis menyesuaikan jumlah kartu) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 justify-items-center">

            <!-- KARTU PROMO 1 (Bisa di-looping pakai foreach nanti) -->
            <div
                class="group w-full max-w-sm bg-slate-800 rounded-2xl overflow-hidden border border-slate-700 hover:border-red-500/50 transition-all duration-300 hover:shadow-2xl hover:shadow-red-500/10">
                <!-- Gambar -->
                <div class="relative aspect-video overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1540959733332-eab4deabeeaf?auto=format&fit=crop&w=800&q=80"
                        alt="Promo Destinasi"
                        class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute top-4 left-4">
                        <span
                            class="bg-red-500 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-widest shadow-lg">
                            Hemat 30%
                        </span>
                    </div>
                </div>

                <!-- Konten -->
                <div class="p-6">
                    <h3 class="text-lg font-bold text-white mb-2 group-hover:text-red-500 transition-colors">
                        Liburan ke Jepang
                    </h3>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6 line-clamp-3">
                        Nikmati keindahan bunga sakura dengan paket penerbangan eksklusif. Fasilitas lengkap, harga
                        terjangkau.
                    </p>

                    <a href="#"
                        class="inline-flex items-center justify-center w-full px-5 py-3 bg-slate-700 hover:bg-red-500 text-white text-sm font-bold rounded-xl transition-all duration-300">
                        Lihat Detail Promo
                    </a>
                </div>
            </div>

            <!-- Kamu bisa tambah kartu kedua/ketiga di sini dengan struktur yang sama -->

        </div>
    </div>
</section>