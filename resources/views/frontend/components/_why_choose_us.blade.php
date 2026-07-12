<!-- ============================================ -->
<!-- SECTION MENGAPA MEMILIH KAMI (WHY CHOOSE US) -->
<!-- ============================================ -->
<section id="section-keunggulan" class="w-full py-16 bg-slate-900 overflow-hidden relative border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- 1. HEADER SECTION -->
        <div class="max-w-3xl mx-auto text-center px-4 mb-14">
            <!-- Tag Label (Disamakan dengan Testimoni) -->
            <span
                class="px-3 py-1 md:px-4 md:py-1.5 rounded-full bg-red-500/10 text-red-400 text-[10px] md:text-xs font-bold border border-red-500/20 mb-4 inline-block tracking-wider uppercase">
                Keunggulan
            </span>

            <!-- Heading (Font Serif dihapus, kembali ke standar) -->
            <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-white mb-4 leading-tight">
                Mengapa Memilih <span class="text-red-500">Kami?</span>
            </h2>

            <!-- Deskripsi -->
            <p class="text-sm md:text-base text-slate-400 max-w-xl mx-auto font-normal">
                Ribuan pelancong memilih kami karena alasan yang nyata.
            </p>
        </div>

        <!-- 2. GRID KARTU KEUNGGULAN -->
        <div id="why-choose-us-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-16">
            <!-- Data Kartu dimuat lewat JS -->
        </div>

        <!-- 3. KARTU LISENSI KOMINFO -->
        <div class="max-w-2xl mx-auto bg-slate-800/80 rounded-2xl p-6 sm:p-8 border border-slate-700 shadow-xl">
            <!-- Header Kartu Lisensi -->
            <div class="flex items-center gap-4 mb-5 border-b border-slate-700/50 pb-5">
                <!-- Ikon Perisai (Kembali ke Merah) -->
                <div
                    class="w-10 h-10 rounded-full bg-slate-700/50 border border-slate-600 flex items-center justify-center text-red-500 shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h3 class="text-base sm:text-lg font-bold text-white leading-tight mb-0.5">
                        Terdaftar PSE Kominfo
                    </h3>
                    <p class="text-[11px] sm:text-xs text-slate-400 font-normal">
                        Penyelenggara Sistem Elektronik Lingkup Privat
                    </p>
                </div>
            </div>

            <!-- Tata Letak Data Lisensi -->
            <div class="space-y-3">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                    <span class="text-[11px] sm:text-xs text-slate-400">No. TDPSE</span>
                    <span
                        class="text-xs sm:text-sm font-semibold text-white text-right">023734.01/DJAI.PSE/05/2026</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                    <span class="text-[11px] sm:text-xs text-slate-400">NIB</span>
                    <span class="text-xs sm:text-sm font-semibold text-white text-right">1805260124976</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                    <span class="text-[11px] sm:text-xs text-slate-400">Nama Usaha</span>
                    <span class="text-xs sm:text-sm font-semibold text-white text-right">PT One Central Ticketing</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                    <span class="text-[11px] sm:text-xs text-slate-400">KBLI</span>
                    <span class="text-xs sm:text-sm font-semibold text-white text-right">79111 - Agen Perjalanan
                        Wisata</span>
                </div>
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1 sm:gap-4">
                    <span class="text-[11px] sm:text-xs text-slate-400">Tanggal Terbit</span>
                    <span class="text-xs sm:text-sm font-semibold text-white text-right">29 Mei 2026</span>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-slate-700/50">
                <p class="text-center text-[10px] text-slate-500 font-normal">
                    Diterbitkan oleh Kementerian Komunikasi dan Digital RI
                </p>
            </div>
        </div>

    </div>
</section>

<!-- SCRIPT GENERATE DATA KEUNGGULAN -->
<script>
    document.addEventListener('DOMContentLoaded', () => {

        // ==========================================
        // 1. DATA JSON
        // ==========================================
        const whyChooseUsData = [
            {
                icon: 'perisai',
                title: "Harga Terbaik",
                description: "Jaminan harga termurah, selisih dikembalikan penuh"
            },
            {
                icon: 'kartu',
                title: "Pembayaran Aman",
                description: "Enkripsi SSL 256-bit, diproses sistem berlisensi BI"
            },
            {
                icon: 'headset',
                title: "Dukungan 24/7",
                description: "Tim CS berpengalaman siap membantu kapan saja"
            },
            {
                icon: 'jam',
                title: "Banyak Metode Bayar",
                description: "Transfer bank, VA, e-wallet, dan kartu kredit"
            }
        ];

        // ==========================================
        // 2. FUNGSI RENDER IKON & CARD
        // ==========================================
        const grid = document.getElementById('why-choose-us-grid');

        const getIconSvg = (iconName) => {
            const icons = {
                perisai: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>`,
                kartu: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>`,
                headset: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-3C9.716 21 3 14.284 3 6V5z"></path></svg>`,
                jam: `<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>`
            };
            return icons[iconName] || icons.perisai;
        };

        const createCard = (keunggulan) => {
            // Class hover disamakan dengan gaya pada testimoni (hover:border-red-500/50 hover:bg-slate-800/80)
            return `
                <div class="bg-slate-800 border border-slate-700 rounded-2xl p-6 md:p-8 flex flex-col items-center text-center hover:border-red-500/50 hover:bg-slate-800/80 transition-all duration-300 cursor-pointer shadow-lg shadow-black/20 group">
                    
                    <!-- Bingkai Ikon (Disamakan dengan avatar testimoni: rounded-xl, group-hover merah menyala) -->
                    <div class="w-12 h-12 rounded-xl bg-slate-700 border border-slate-600 flex items-center justify-center text-white mb-5 group-hover:bg-red-500 group-hover:border-red-400 group-hover:shadow-lg group-hover:shadow-red-500/30 transition-all duration-300">
                        ${getIconSvg(keunggulan.icon)}
                    </div>
                    
                    <h3 class="text-base font-bold text-white mb-2">${keunggulan.title}</h3>
                    <p class="text-slate-400 text-xs font-normal leading-relaxed">
                        ${keunggulan.description}
                    </p>
                </div>
            `;
        };

        // ==========================================
        // 3. APPLY KE DOM
        // ==========================================
        grid.innerHTML = whyChooseUsData.map(createCard).join('');
    });
</script>