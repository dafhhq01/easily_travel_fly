<!-- ============================================ -->
<!-- SECTION TESTIMONI (INFINITE MARQUEE)         -->
<!-- ============================================ -->
<style>
    /* Animasi infinite scroll dari kanan ke kiri */
    .animate-marquee {
        animation: marquee 35s linear infinite;
        width: max-content;
    }

    /* (Efek pause saat hover sudah dihapus sesuai permintaan) */

    @keyframes marquee {
        0% {
            transform: translateX(0);
        }

        100% {
            transform: translateX(-50%);
        }
    }
</style>

<section id="section-testimoni" class="w-full py-16 bg-slate-900 overflow-hidden relative border-t border-slate-800">

    <!-- HEADER TESTIMONI -->
    <div class="max-w-4xl mx-auto text-center px-4 mb-12">
        <span
            class="px-3 py-1 md:px-4 md:py-1.5 rounded-full bg-red-500/10 text-red-400 text-[10px] md:text-xs font-bold border border-red-500/20 mb-4 inline-block tracking-wider uppercase">
            Ulasan Pengguna
        </span>
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-white mb-4 leading-tight">
            Apa Kata Pelanggan <span class="text-red-500">Kami</span>
        </h2>
        <p class="text-sm md:text-base text-slate-400 max-w-xl mx-auto font-normal">
            Dipercaya lebih dari 2 juta traveler di seluruh Indonesia.
        </p>
    </div>

    <!-- INFINITE SLIDER CONTAINER -->
    <!-- Class 'group' pada pembungkus ini sudah dihapus agar tidak memicu hover masal -->
    <div class="relative w-full flex overflow-hidden">

        <div
            class="absolute top-0 bottom-0 left-0 w-12 md:w-32 bg-gradient-to-r from-slate-900 to-transparent z-10 pointer-events-none">
        </div>
        <div
            class="absolute top-0 bottom-0 right-0 w-12 md:w-32 bg-gradient-to-l from-slate-900 to-transparent z-10 pointer-events-none">
        </div>

        <div id="testimonial-track" class="animate-marquee flex gap-4 md:gap-6 px-4 md:px-6">
            <!-- Testimonial Cards dimuat lewat JS -->
        </div>

    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const testimonialsData = [
            { name: "Sari Dewi", location: "Surabaya", rating: 5, text: "Sudah beberapa kali pakai untuk perjalanan keluarga. Selalu memuaskan, CS responsif dan ramah." },
            { name: "Ahmad Fauzi", location: "Bandung", rating: 5, text: "Proses refund waktu penerbangan dibatalkan sangat mudah dan dana kembali tepat waktu. Recommended!" },
            { name: "Rina Kartika", location: "Medan", rating: 5, text: "Antarmuka yang simpel banget, booking tiket 5 menit selesai. Pilihan kursi juga banyak dan harganya transparan." },
            { name: "Budi Santoso", location: "Jakarta", rating: 5, text: "Sangat mudah dan cepat! Tiket langsung terbit dan harga lebih murah dibanding platform lain yang pernah kucoba." },
            { name: "Doni Pratama", location: "Yogyakarta", rating: 5, text: "Sudah 3 tahun setia pakai layanan ini. Transparansi harga selalu yang terbaik tanpa ada biaya tersembunyi." },
            { name: "Citra Lestari", location: "Bali", rating: 4, text: "Aplikasi lancar dan gak ribet. Sayangnya promo kadang cepat habis, tapi overall sangat memuaskan untuk liburan!" }
        ];

        const track = document.getElementById('testimonial-track');

        const generateStars = (rating) => {
            let stars = '';
            for (let i = 0; i < 5; i++) {
                if (i < rating) {
                    stars += `<svg class="w-4 h-4 md:w-5 md:h-5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
                } else {
                    stars += `<svg class="w-4 h-4 md:w-5 md:h-5 text-slate-600" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>`;
                }
            }
            return stars;
        };

        const createCard = (testimonial) => {
            const initial = testimonial.name.charAt(0).toUpperCase();
            return `
                <div class="w-[280px] md:w-[380px] shrink-0 bg-slate-800 border border-slate-700 rounded-2xl p-6 md:p-8 flex flex-col justify-between hover:border-red-500/50 hover:bg-slate-800/80 transition-all duration-300 cursor-pointer shadow-lg shadow-black/20 group">
                    <div>
                        <div class="flex gap-1 mb-5">
                            ${generateStars(testimonial.rating)}
                        </div>
                        <p class="text-slate-300 text-sm md:text-base leading-relaxed mb-6 font-light">
                            "${testimonial.text}"
                        </p>
                    </div>
                    
                    <div class="border-t border-slate-700/50 pt-5 mt-auto flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl bg-slate-700 border border-slate-600 text-white flex items-center justify-center font-bold text-lg group-hover:bg-red-500 group-hover:border-red-400 group-hover:shadow-lg group-hover:shadow-red-500/30 transition-all duration-300">
                            ${initial}
                        </div>
                        <div>
                            <h4 class="text-white font-bold text-sm leading-none mb-1">${testimonial.name}</h4>
                            <p class="text-slate-400 text-xs">${testimonial.location}</p>
                        </div>
                    </div>
                </div>
            `;
        };

        let cardsHTML = testimonialsData.map(createCard).join('');
        track.innerHTML = cardsHTML + cardsHTML;
    });
</script>