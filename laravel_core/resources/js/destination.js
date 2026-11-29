// ==========================================
// LOGIKA MODAL DESTINASI & PENCARIAN (SUPPORT MULTI KOTA)
// ==========================================

window.currentDestinationType = 'departure';
window.searchTimeout = null;

const destinationModal = document.getElementById('destinationModal');
const destinationModalContainer = document.getElementById('destinationModalContainer');
const searchInput = document.getElementById('airportSearchInput');
const searchSpinner = document.getElementById('searchSpinner');
const resultsList = document.getElementById('airportResultsList');
const modalTitle = document.getElementById('destinationModalTitle');

// 1. FUNGSI RENDER LIST BANDARA
window.renderAirportList = function (data) {
    resultsList.innerHTML = '';

    if (!data || data.length === 0) {
        resultsList.innerHTML = `
            <li class="px-4 py-6 text-center text-white/50">
                <p class="text-xs">Destinasi tidak ditemukan.</p>
            </li>
        `;
        return;
    }

    data.forEach(airport => {
        const li = document.createElement('li');
        li.className = "flex items-center gap-3 p-2 hover:bg-white/5 cursor-pointer transition-colors rounded-lg group";

        li.onclick = () => window.selectDestination(airport.id, airport.iata_code, airport.city_name, airport.airport_name);

        li.innerHTML = `
            <div class="text-sm font-bold text-white w-10 text-center bg-white/5 rounded py-1 group-hover:bg-red-500/20 group-hover:text-red-400 transition-colors">
                ${airport.iata_code}
            </div>
            <div class="flex-1 overflow-hidden">
                <div class="text-xs font-semibold text-white truncate">${airport.city_name}</div>
                <div class="text-[10px] text-white/50 truncate">${airport.airport_name}</div>
            </div>
        `;
        resultsList.appendChild(li);
    });
};

// 2. OPEN MODAL DENGAN PENYESUAIAN JUDUL (RUTE 1 & RUTE 2)
window.openDestinationModal = function (type) {
    window.currentDestinationType = type;

    // Objek pemetaan judul modal agar lebih rapi
    const titles = {
        'departure': 'Pilih Kota Asal (Rute 1)',
        'arrival': 'Pilih Kota Tujuan (Rute 1)',
        'leg2_departure': 'Pilih Kota Asal (Rute 2)',
        'leg2_arrival': 'Pilih Kota Tujuan (Rute 2)'
    };
    modalTitle.innerText = titles[type] || 'Pilih Kota Destinasi';

    // Pastikan list kembali ke state awal jika input kosong
    if (searchInput.value.trim() === '') {
        window.resetResultsState();
    }

    destinationModal.classList.remove('opacity-0', 'pointer-events-none');
    destinationModalContainer.classList.remove('scale-95');

    setTimeout(() => { searchInput.focus(); }, 100);
};

// 3. CLOSE MODAL
window.closeDestinationModal = function () {
    destinationModal.classList.add('opacity-0', 'pointer-events-none');
    destinationModalContainer.classList.add('scale-95');

    setTimeout(() => {
        searchInput.value = '';
        window.resetResultsState();
    }, 300);
};

// 4. RESET STATE LIST BANDARA
window.resetResultsState = function () {
    window.renderAirportList(window.allAirports || []);
};

// Initialize modal content saat DOM selesai di load
document.addEventListener('DOMContentLoaded', () => {
    if (resultsList) {
        window.resetResultsState();
    }
});

// 5. EVENT LISTENER SEARCH (LOCAL FILTER DEBOUNCED)
if (searchInput) {
    searchInput.addEventListener('input', function (e) {
        clearTimeout(window.searchTimeout);
        const query = e.target.value.trim();

        if (query.length < 2) {
            window.resetResultsState();
            searchSpinner.classList.add('hidden');
            return;
        }

        searchSpinner.classList.remove('hidden');

        window.searchTimeout = setTimeout(() => {
            const filteredData = (window.allAirports || []).filter(airport => {
                const searchStr = query.toLowerCase();
                return airport.city_name.toLowerCase().includes(searchStr) ||
                    airport.airport_name.toLowerCase().includes(searchStr) ||
                    airport.iata_code.toLowerCase().includes(searchStr);
            });

            searchSpinner.classList.add('hidden');
            window.renderAirportList(filteredData);

        }, 300);
    });
}

// 6. AKSI MEMILIH BANDARA (Otomatis cocok dengan prefix apapun)
window.selectDestination = function (id, iata, city, name) {
    const type = window.currentDestinationType;

    const inputEl = document.getElementById('input_' + type);
    const iataEl = document.getElementById('iata_' + type);
    const cityEl = document.getElementById('city_' + type);
    const nameEl = document.getElementById('name_' + type);

    if (inputEl) inputEl.value = id;
    if (iataEl) iataEl.innerText = iata;

    if (cityEl) {
        cityEl.innerText = city;
        cityEl.classList.remove('text-white/50');
        cityEl.classList.add('text-white');
    }

    if (nameEl) nameEl.innerText = name;

    window.closeDestinationModal();
};

// 7. SWAP DESTINATIONS YANG SUPPORT RUTE 1 & RUTE 2
// Bisa dipanggil pakai swapDestinations() atau swapDestinations('leg2')
window.swapDestinations = function (prefixType = '') {
    const depPrefix = prefixType ? `${prefixType}_departure` : 'departure';
    const arrPrefix = prefixType ? `${prefixType}_arrival` : 'arrival';

    const fields = ['input', 'iata', 'city', 'name'];
    fields.forEach(field => {
        const depElement = document.getElementById(`${field}_${depPrefix}`);
        const arrElement = document.getElementById(`${field}_${arrPrefix}`);

        if (depElement && arrElement) {
            if (field === 'input') {
                const temp = depElement.value;
                depElement.value = arrElement.value;
                arrElement.value = temp;
            } else {
                const temp = depElement.innerText;
                depElement.innerText = arrElement.innerText;
                arrElement.innerText = temp;
            }
        }
    });
};

// Alias fungsi agar penamaan di HTML bebas pilih swapDestinations atau swapLocations
window.swapLocations = window.swapDestinations;