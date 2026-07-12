<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<style>
    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    .dest-card { transition: all 0.3s ease-in-out; }

    .swiper-slide {
        width: 280px !important;
        height: 400px !important;
        display: flex;
    }

    @media (min-width: 768px) {
        .swiper-slide { width: 340px !important; }
    }

    .swiper-pagination-bullet {
        background: #64748b !important;
        opacity: 0.5 !important;
        transition: all 0.3s ease !important;
        width: 8px !important;
        height: 8px !important;
    }

    .swiper-pagination-bullet-active {
        background: #ef4444 !important;
        opacity: 1 !important;
        width: 24px !important;
        border-radius: 4px !important;
    }

    /* CUSTOM NAVIGATION ARROWS */
    .swiper-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 20;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .swiper-nav-btn:hover {
        background: #ef4444;
        border-color: #ef4444;
        transform: translateY(-50%) scale(1.1);
    }

    .swiper-nav-btn.swiper-button-disabled {
        opacity: 0.3;
        cursor: not-allowed;
    }

    .swiper-nav-btn.swiper-button-disabled:hover {
        background: rgba(255,255,255,0.15);
        border-color: rgba(255,255,255,0.2);
        transform: translateY(-50%) scale(1);
    }

    .swiper-btn-prev { left: 10px; }
    .swiper-btn-next { right: 10px; }

    @media (min-width: 768px) {
        .swiper-btn-prev { left: 20px; }
        .swiper-btn-next { right: 20px; }
    }

    /* Loading shimmer */
    .shimmer {
        background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%);
        background-size: 200% 100%;
        animation: shimmer 1.5s infinite;
    }

    @keyframes shimmer {
        0% { background-position: 200% 0; }
        100% { background-position: -200% 0; }
    }
</style>

<section id="section-destinasi" class="w-full py-16 bg-slate-900 text-white overflow-hidden">
    
    <!-- 1. HEADER DESTINASI (Tetap ditahan lebarnya agar rapi & mudah dibaca) -->
    <div class="max-w-4xl mx-auto text-center flex flex-col items-center mb-10 md:mb-14 px-4">
        
        <!-- Tag Label -->
        <span class="px-3 py-1 md:px-4 md:py-1.5 rounded-full bg-red-500/10 text-red-400 text-[10px] md:text-xs font-bold border border-red-500/20 mb-4 inline-block tracking-wider uppercase">
            Destinasi Populer
        </span>

        <!-- Heading -->
        <h2 class="text-3xl sm:text-4xl md:text-5xl font-bold tracking-tight text-white mb-4 md:mb-5 leading-tight">
            Penawaran dari <span class="text-red-500">{{ $defaultDeparture->city_name ?? 'Jakarta' }}</span>
        </h2>

        <!-- Deskripsi -->
        <p class="text-sm md:text-base text-slate-300 max-w-xl mx-auto font-normal mb-8">
            Eksplorasi berbagai rute penerbangan favorit dengan harga terbaik dan pengalaman terbang yang tak terlupakan.
        </p>

        <!-- Filter Buttons -->
        <div class="inline-flex items-center justify-center gap-1 md:gap-2 p-1.5 bg-slate-800 rounded-full border border-slate-700">
            <button id="btn-domestik" onclick="filterDestinations('domestik')"
                class="filter-btn px-6 py-2.5 md:px-8 md:py-3 rounded-full text-sm md:text-base font-bold transition-all duration-300 bg-red-600 text-white shadow-lg shadow-red-600/30">
                Domestik
            </button>
            <button id="btn-internasional" onclick="filterDestinations('internasional')"
                class="filter-btn px-6 py-2.5 md:px-8 md:py-3 rounded-full text-sm md:text-base font-medium transition-all duration-300 bg-slate-800 text-slate-400 border border-transparent hover:bg-slate-700 hover:text-white">
                Internasional
            </button>
        </div>
        
    </div>

    <!-- 2. SLIDER CONTAINER (Ubah menjadi Full Width) -->
    <!-- Hapus class 'container', 'max-w-6xl', dan 'mx-auto' di parent ini -->
    <div class="relative w-full">
        <!-- Hapus padding horizontal (px-8 md:px-16) agar slide bisa terpotong mulus di tepi layar -->
        <div class="swiper mySwiper w-full py-10 min-h-[480px]">

            <!-- NAVIGATION ARROWS -->
            <button class="swiper-nav-btn swiper-btn-prev" id="navPrev" aria-label="Previous">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
                </svg>
            </button>
            <button class="swiper-nav-btn swiper-btn-next" id="navNext" aria-label="Next">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                </svg>
            </button>

            <div class="swiper-wrapper" id="slider-container">
                @forelse ($popularDestinations as $index => $dest)
                    @php
                        $jenisDestinasi = strtolower($dest->country) == 'indonesia' ? 'domestik' : 'internasional';
                    @endphp

                    <div class="swiper-slide dest-card relative rounded-3xl overflow-hidden cursor-pointer group shadow-2xl"
                        data-type="{{ $jenisDestinasi }}"
                        data-id="{{ $dest->id }}"
                        data-city="{{ $dest->city_name }}"
                        data-country="{{ $dest->country }}"
                        data-code="{{ $dest->country_code ?? $dest->iata_code }}"
                        data-image="{{ asset('storage/' . $dest->image_path) }}"
                        data-eco-price="{{ $dest->lowest_economy }}"
                        data-bis-price="{{ $dest->lowest_business }}"
                        data-first-price="{{ $dest->lowest_first }}">

                        <!-- Background Image -->
                        <img src="{{ asset('storage/' . $dest->image_path) }}" alt="{{ $dest->city_name }}"
                            class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700"
                            loading="{{ $index < 4 ? 'eager' : 'lazy' }}">

                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900 via-slate-900/40 to-transparent opacity-90"></div>

                        <!-- Badge -->
                        <div class="absolute top-4 right-4 bg-white/20 backdrop-blur-md px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                            {{ $dest->country_code ?? $dest->iata_code }}
                        </div>

                        <!-- Content -->
                        <div class="absolute bottom-0 left-0 w-full p-6">
                            <h3 class="text-3xl font-bold mb-1">{{ $dest->city_name }}</h3>
                            <p class="text-xs text-gray-300 tracking-widest uppercase mb-3">{{ $dest->country }}</p>

                            <p class="text-sm text-red-400 font-semibold mb-3">
                                Mulai
                                <span class="text-xl text-white font-bold ml-1">
                                    {{ $dest->lowest_economy ? 'Rp ' . number_format($dest->lowest_economy, 0, ',', '.') : ($dest->lowest_business ? 'Rp ' . number_format($dest->lowest_business, 0, ',', '.') : '-') }}
                                </span>
                                <span class="text-xs font-normal text-gray-400">/org</span>
                            </p>

                            <div class="flex gap-2">
                                @if($dest->lowest_economy)
                                    <span class="text-[10px] bg-slate-800 px-2 py-1 rounded border border-slate-600">EKO</span>
                                @endif
                                @if($dest->lowest_business)
                                    <span class="text-[10px] bg-slate-800 px-2 py-1 rounded border border-slate-600">BIS</span>
                                @endif
                                @if($dest->lowest_first)
                                    <span class="text-[10px] bg-slate-800 px-2 py-1 rounded border border-slate-600">FIRST</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="w-full flex items-center justify-center min-h-[300px] text-center text-gray-400">Belum ada destinasi populer.</div>
                @endempty
            </div>

            <div class="swiper-pagination mt-8" id="slider-pagination"></div>
        </div>
    </div>
</section>

<!-- MODAL -->
<div id="destModal"
    class="fixed inset-0 z-[100] flex items-center justify-center opacity-0 pointer-events-none transition-opacity duration-300 bg-slate-900/80 backdrop-blur-sm px-4">
    <div class="bg-slate-800 w-full max-w-md rounded-2xl overflow-hidden shadow-2xl transform scale-95 transition-transform duration-300"
        id="modalContent">

        <div class="relative h-48 w-full">
            <img id="m-image" src="" alt="Destinasi" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-800 to-transparent"></div>

            <button type="button" onclick="closeDestModal()"
                class="absolute top-4 right-4 z-[60] bg-black/60 hover:bg-black/90 p-2.5 rounded-full text-white backdrop-blur-md transition-all cursor-pointer">
                <svg class="w-5 h-5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <div class="absolute bottom-4 left-6 flex items-center gap-3">
                <span id="m-code" class="text-sm font-bold bg-white/20 px-2 py-1 rounded"></span>
                <div>
                    <h3 id="m-city" class="text-2xl font-bold text-white leading-tight"></h3>
                    <p id="m-country" class="text-xs text-gray-300"></p>
                </div>
            </div>
        </div>

        <div class="p-6 max-h-[50vh] overflow-y-auto hide-scrollbar">
            <p class="text-xs font-bold text-gray-400 mb-4 tracking-wider uppercase">Pilih Kelas Penerbangan</p>
            <div id="modal-classes-container" class="space-y-3"></div>
            <p class="text-center text-[10px] text-gray-400 mt-6">*Harga per orang, return trip, belum termasuk pajak</p>
        </div>
    </div>
</div>

<script>
    // ============================================
    // CONFIG & STATE
    // ============================================
    const SWIPER_CONFIG = {
        // Threshold loop: jumlah slide minimal agar loop terasa seamless
        LOOP_MIN_SLIDES: 6,         // Bisa loop teknis
        LOOP_OPTIMAL_SLIDES: 10,    // Loop smooth
        LOOP_PERFECT_SLIDES: 15,    // Loop tak terbatas feel
    };

    let swiperInstance = null;
    let allSlides = [];
    let currentArrivalId = null;
    const destModal = document.getElementById('destModal');
    const destModalContent = document.getElementById('modalContent');

    // ============================================
    // INIT
    // ============================================
    function initPopularDestinations() {
        const slidesNodes = document.querySelectorAll('.dest-card');
        if (slidesNodes.length === 0) return;

        slidesNodes.forEach(slide => {
            allSlides.push(slide.cloneNode(true));
        });

        filterDestinations('domestik');
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPopularDestinations);
    } else {
        initPopularDestinations();
    }

    // ============================================
    // FILTER
    // ============================================
    function filterDestinations(type) {
        const btnDomestik = document.getElementById('btn-domestik');
        const btnInternasional = document.getElementById('btn-internasional');
        const wrapper = document.getElementById('slider-container');

        // Toggle button styles
        const activeClass = ['bg-red-600', 'text-white', 'shadow-lg', 'shadow-red-600/30'];
        const inactiveClass = ['bg-slate-800', 'text-slate-400', 'border', 'border-slate-600', 'hover:bg-slate-700', 'hover:text-white'];

        if (type === 'domestik') {
            btnDomestik?.classList.add(...activeClass);
            btnDomestik?.classList.remove(...inactiveClass);
            btnInternasional?.classList.add(...inactiveClass);
            btnInternasional?.classList.remove(...activeClass);
        } else {
            btnInternasional?.classList.add(...activeClass);
            btnInternasional?.classList.remove(...inactiveClass);
            btnDomestik?.classList.add(...inactiveClass);
            btnDomestik?.classList.remove(...activeClass);
        }

        // Destroy existing swiper
        if (swiperInstance !== null) {
            swiperInstance.destroy(true, true);
            swiperInstance = null;
        }

        // Build filtered slides
        wrapper.innerHTML = '';
        const filteredSlides = allSlides.filter(slide => slide.getAttribute('data-type') === type);

        if (filteredSlides.length === 0) {
            // Tampilan saat kosong: Ditengahkan (flex, items-center, justify-center)
            wrapper.innerHTML = '<div class="w-full flex items-center justify-center min-h-[300px] text-center text-slate-400 font-medium text-lg">Sekarang belum ada destinasi populer di kategori ini.</div>';
            toggleNavAndPagination(false); // Hide Panah & Dots
            return;
        }

        // Show all filtered slides
        filteredSlides.forEach(slide => {
            wrapper.appendChild(slide.cloneNode(true));
        });

        // Tampilkan kembali panah & dots karena ada isinya
        toggleNavAndPagination(true);

        // Init swiper after DOM update
        requestAnimationFrame(() => {
            initSwiper(filteredSlides.length);
        });
    }

    // ============================================
    // SWIPER INIT - PROFESSIONAL CONFIG
    // ============================================
    function initSwiper(slideCount) {
        const canLoop = slideCount >= SWIPER_CONFIG.LOOP_MIN_SLIDES;
        const initialSlide = canLoop ? 0 : Math.floor(slideCount / 2);

        swiperInstance = new Swiper('.mySwiper', {
            effect: 'coverflow', // <--- AKTIFKAN INI
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            loop: canLoop,
            loopAdditionalSlides: 3,

            // KONFIGURASI 3D
            coverflowEffect: {
                rotate: 25,       // Kemiringan kartu samping (sumbu Y)
                stretch: 0,       // Jarak antar slide
                depth: 150,       // Seberapa "dalam" kartu samping ditarik ke belakang
                modifier: 1,      // Kekuatan efek
                slideShadows: true, // Bayangan gelap di kartu samping agar terlihat 3D
            },

            spaceBetween: 24,
            initialSlide: initialSlide,
            speed: 600,

            // Navigation arrows
            navigation: {
                nextEl: '#navNext',
                prevEl: '#navPrev',
                disabledClass: 'swiper-button-disabled',
            },

            // Pagination
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
                dynamicBullets: slideCount > 8,   // Dynamic bullets kalau banyak slide
                dynamicMainBullets: 4,
            },

            // Smooth transition
            speed: 600,
            grabCursor: true,

            // Keyboard & accessibility
            keyboard: { enabled: true },
            a11y: {
                prevSlideMessage: 'Slide sebelumnya',
                nextSlideMessage: 'Slide berikutnya',
            },

            // Responsive breakpoints
            breakpoints: {
                320: {
                    spaceBetween: 16,
                },
                768: {
                    spaceBetween: 24,
                },
                1024: {
                    spaceBetween: 32,
                }
            },

            // Event handlers
            on: {
                init: function() {
                    toggleNavAndPagination(slideCount > 1);
                    updateSlideClickHandlers();
                },
                slideChange: function() {
                    updateSlideClickHandlers();
                },
                click: function(swiper, event) {
                    // Dapatkan slide yang diklik
                    const clickedSlide = swiper.clickedSlide;
                    if (!clickedSlide) return;

                    const isActive = clickedSlide.classList.contains('swiper-slide-active');

                    if (isActive) {
                        // Kalau slide sudah di tengah -> buka modal
                        openDestModal(clickedSlide);
                    }
                    // Kalau bukan aktif, swiper otomatis slide ke tengah (grabCursor + slideToClickedSlide tidak di-set)
                }
            }
        });
    }

    // ============================================
    // SLIDE CLICK HANDLERS
    // ============================================
    function updateSlideClickHandlers() {
        const slides = document.querySelectorAll('.swiper-slide');

        slides.forEach(slide => {
            const isActive = slide.classList.contains('swiper-slide-active');

            if (isActive) {
                slide.style.cursor = 'pointer';
                slide.classList.add('ring-2', 'ring-red-500/50');
            } else {
                slide.style.cursor = 'grab';
                slide.classList.remove('ring-2', 'ring-red-500/50');
            }
        });
    }

    // ============================================
    // NAV BUTTONS & PAGINATION VISIBILITY
    // ============================================
    function toggleNavAndPagination(show) {
        const prev = document.getElementById('navPrev');
        const next = document.getElementById('navNext');
        const pagination = document.getElementById('slider-pagination'); // Mengambil div dot

        if (show) {
            prev?.classList.remove('hidden');
            next?.classList.remove('hidden');
            pagination?.classList.remove('hidden'); // Munculkan dot
        } else {
            prev?.classList.add('hidden');
            next?.classList.add('hidden');
            pagination?.classList.add('hidden'); // Hilangkan dot
        }
    }

    // ============================================
    // MODAL
    // ============================================
    function openDestModal(card) {
        currentArrivalId = card.getAttribute('data-id');

        document.getElementById('m-city').innerText = card.getAttribute('data-city');
        document.getElementById('m-country').innerText = card.getAttribute('data-country');
        document.getElementById('m-code').innerText = card.getAttribute('data-code');
        document.getElementById('m-image').src = card.getAttribute('data-image');

        const prices = {
            'Ekonomi': card.getAttribute('data-eco-price'),
            'Bisnis': card.getAttribute('data-bis-price'),
            'First Class': card.getAttribute('data-first-price')
        };

        const container = document.getElementById('modal-classes-container');
        container.innerHTML = '';

        for (const [className, price] of Object.entries(prices)) {
            if (price && price !== "") {
                const formattedPrice = 'Rp ' + parseInt(price).toLocaleString('id-ID');
                const desc = className === 'Ekonomi'
                    ? 'Kursi standar, hemat & nyaman'
                    : (className === 'Bisnis' ? 'Kursi lebar, prioritas boarding' : 'Kemewahan maksimal di udara');

                container.insertAdjacentHTML('beforeend', `
                    <div onclick="redirectToSearch('${className}')"
                         class="bg-slate-700 border border-slate-600 rounded-xl p-4 flex justify-between items-center hover:border-red-500 hover:bg-slate-600 transition cursor-pointer group">
                        <div>
                            <h4 class="font-bold text-white group-hover:text-red-400 transition">${className}</h4>
                            <p class="text-xs text-gray-300">${desc}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] text-gray-400">mulai</p>
                            <p class="font-bold text-red-500 text-lg">${formattedPrice}</p>
                        </div>
                    </div>
                `);
            }
        }

        if (container.innerHTML === '') {
            container.innerHTML = '<p class="text-sm text-gray-400 text-center">Tiket belum tersedia untuk rute ini.</p>';
        }

        destModal.classList.remove('opacity-0', 'pointer-events-none');
        destModalContent.classList.remove('scale-95');
        destModalContent.classList.add('scale-100');
        document.body.style.overflow = 'hidden';
    }

    function closeDestModal() {
        destModal.classList.add('opacity-0', 'pointer-events-none');
        destModalContent.classList.remove('scale-100');
        destModalContent.classList.add('scale-95');
        document.body.style.overflow = 'auto';
    }

    destModal?.addEventListener('click', function(e) {
        if (e.target === destModal) closeDestModal();
    });

    // Escape key to close
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !destModal.classList.contains('opacity-0')) {
            closeDestModal();
        }
    });

    // ============================================
    // REDIRECT
    // ============================================
    function redirectToSearch(flightClass) {
        const searchUrl = "{{ url('/search') }}";
        const departureId = "{{ $defaultDeparture->id ?? 1 }}";
        const today = "{{ \Carbon\Carbon::now('Asia/Jakarta')->format('Y-m-d') }}";

        const params = new URLSearchParams({
            trip_type: 'one_way',
            departure_airport_id: departureId,
            arrival_airport_id: currentArrivalId,
            departure_date: today,
            adults: 1,
            children: 0,
            infants: 0,
            flight_class: flightClass,
            promo_code: ''
        });
        window.location.href = `${searchUrl}?${params.toString()}`;
    }
</script>