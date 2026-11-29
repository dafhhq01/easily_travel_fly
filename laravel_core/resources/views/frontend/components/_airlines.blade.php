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
                    data-airline-id="{{ $airline->id }}"
                    tabindex="0"
                    role="button"
                    aria-label="Lihat penerbangan {{ $airline->name }}"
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

<!-- ============================================ -->
<!-- MODAL POPUP PREVIEW PENERBANGAN MASKAPAI     -->
<!-- ============================================ -->
<div id="airline-flights-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-slate-950/80 p-4 backdrop-blur-sm pointer-events-auto"
    role="dialog" aria-modal="true" aria-labelledby="airline-flights-title">
    <div class="relative z-10 w-full max-w-md overflow-hidden rounded-2xl border border-slate-700 bg-slate-900 shadow-2xl flex flex-col max-h-[85vh] pointer-events-auto">

        <!-- HEADER MODAL (SUDAH DIPERBAIKI UKURAN LOGONYA) -->
        <div class="flex items-center justify-between border-b border-slate-800 px-6 py-4 relative z-10 bg-slate-900">
            <div class="flex items-center gap-3 min-w-0">
                <!-- Kotak Logo dikunci mati ukurannya (h-10 w-14) dan overflow-hidden -->
                <div class="flex h-10 w-14 shrink-0 items-center justify-center rounded-lg bg-white p-1.5 overflow-hidden shadow-sm">
                    <img id="airline-flights-logo" class="h-full w-full object-contain" alt="">
                </div>
                <div class="min-w-0">
                    <h3 id="airline-flights-title" class="truncate text-base font-bold text-white">Penerbangan Maskapai</h3>
                    <p id="airline-flights-subtitle" class="text-xs text-slate-400">Memuat penerbangan...</p>
                </div>
            </div>
            <button id="airline-flights-close" type="button" class="rounded-full p-2 text-slate-400 transition hover:bg-slate-800 hover:text-white shrink-0 ml-2"
                aria-label="Tutup">
                <span class="text-xl leading-none">&times;</span>
            </button>
        </div>

        <!-- KONTEN LIST PENERBANGAN (Dibuat bisa di-scroll dengan aman) -->
        <div id="airline-flights-content" class="overflow-y-auto p-4 space-y-2.5 flex-1">
            <p class="py-8 text-center text-sm text-slate-400">Memuat penerbangan...</p>
        </div>

        <!-- FOOTER MODAL -->
        <div class="border-t border-slate-800 bg-slate-900 p-4 shrink-0">
            <a id="airline-flights-all" class="block w-full rounded-xl bg-red-600 px-4 py-3 text-center text-xs sm:text-sm font-bold text-white transition hover:bg-red-700 shadow-lg shadow-red-600/20">
                Lihat Semua Penerbangan Maskapai Ini
            </a>
        </div>
    </div>
</div>

<script>
    (() => {
        const modal = document.getElementById('airline-flights-modal');
        const content = document.getElementById('airline-flights-content');
        const title = document.getElementById('airline-flights-title');
        const subtitle = document.getElementById('airline-flights-subtitle');
        const logo = document.getElementById('airline-flights-logo');
        const allFlightsLink = document.getElementById('airline-flights-all');
        const closeButton = document.getElementById('airline-flights-close');
        const airlineCards = document.querySelectorAll('[data-airline-id]');

        const formatPrice = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            maximumFractionDigits: 0
        });

        const escapeHtml = (value) => String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        const renderFlights = (flights) => {
            if (!flights.length) {
                content.innerHTML = '<p class="py-8 text-center text-sm text-slate-400">Belum ada rute penerbangan tersedia untuk maskapai ini.</p>';
                return;
            }

            content.innerHTML = flights.map((flight) => `
                <a href="/flight/${flight.id}" class="block rounded-xl border border-slate-800 bg-slate-800/50 p-3.5 transition hover:border-red-500/60 hover:bg-slate-800">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-wider text-red-400">${escapeHtml(flight.flight_number || 'Penerbangan')}</p>
                            <p class="mt-0.5 text-sm font-extrabold text-white flex items-center gap-1.5 truncate">
                                <span>${escapeHtml(flight.departure_airport.iata_code)}</span>
                                <span class="text-slate-500 font-normal">&rarr;</span>
                                <span>${escapeHtml(flight.arrival_airport.iata_code)}</span>
                            </p>
                            <p class="text-[11px] text-slate-400 truncate">${escapeHtml(flight.departure_airport.city_name)} &rarr; ${escapeHtml(flight.arrival_airport.city_name)}</p>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-xs sm:text-sm font-bold text-white">${formatPrice.format(flight.price)}</p>
                            <div class="mt-1 flex items-center justify-end gap-1 text-[10px] text-slate-400">
                                <span class="inline-block h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                <span>${escapeHtml(flight.departure_time)} WIB</span>
                                <span class="text-slate-600">·</span>
                                <span class="rounded bg-slate-700/60 px-1 py-0.5 text-[9px] text-slate-300 font-medium">${escapeHtml(flight.class)}</span>
                            </div>
                        </div>
                    </div>
                </a>
            `).join('');
        };

        const openModal = async (airlineId) => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            content.innerHTML = '<p class="py-8 text-center text-sm text-slate-400">Memuat rute penerbangan...</p>';
            allFlightsLink.removeAttribute('href');

            try {
                const response = await fetch(`/airlines/${airlineId}/flights/preview`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    throw new Error('Gagal memuat data.');
                }

                const data = await response.json();
                title.textContent = data.airline.name;
                subtitle.textContent = `${data.flights.length} rute populer tersedia`;
                logo.src = data.airline.logo_url || '';
                logo.alt = data.airline.name;
                allFlightsLink.href = `/airlines/${airlineId}/flights`;

                renderFlights(data.flights);
            } catch (error) {
                content.innerHTML = '<p class="py-8 text-center text-sm text-red-400">Gagal memuat data penerbangan. Silakan coba lagi.</p>';
            }
        };

        airlineCards.forEach((card) => {
            const handleOpen = () => openModal(card.dataset.airlineId);
            card.addEventListener('click', handleOpen);
            card.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' || event.key === ' ') {
                    event.preventDefault();
                    handleOpen();
                }
            });
        });

        closeButton.addEventListener('click', closeModal);
        modal.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    })();
</script>