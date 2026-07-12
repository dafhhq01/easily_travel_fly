// ==========================================
// LOGIKA MODAL DESTINASI & PENCARIAN
// ==========================================

window.currentDestinationType = 'departure'; 
window.searchTimeout = null;

const destinationModal = document.getElementById('destinationModal');
const destinationModalContainer = document.getElementById('destinationModalContainer');
const searchInput = document.getElementById('airportSearchInput');
const searchSpinner = document.getElementById('searchSpinner');
const resultsList = document.getElementById('airportResultsList');
const modalTitle = document.getElementById('destinationModalTitle');

// FUNGSI RENDER LIST (Desain disesuaikan dengan referensi gambar)
window.renderAirportList = function(data) {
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
        // Padding dikurangi jadi p-2, gap diperkecil jadi gap-3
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

window.openDestinationModal = function(type) {
    window.currentDestinationType = type;
    modalTitle.innerText = type === 'departure' ? 'Pilih Kota Asal' : 'Pilih Kota Tujuan';
    
    // Pastikan list kembali ke state awal (menampilkan semua bandara) jika input kosong
    if (searchInput.value.trim() === '') {
        window.resetResultsState();
    }

    destinationModal.classList.remove('opacity-0', 'pointer-events-none');
    destinationModalContainer.classList.remove('scale-95');
    
    setTimeout(() => { searchInput.focus(); }, 100);
};

window.closeDestinationModal = function() {
    destinationModal.classList.add('opacity-0', 'pointer-events-none');
    destinationModalContainer.classList.add('scale-95');
    
    setTimeout(() => {
        searchInput.value = '';
        window.resetResultsState();
    }, 300);
};

// Reset State sekarang BUKAN menampilkan teks "Mulai mengetik", 
// melainkan merender semua daftar bandara yang dikirim dari Backend
window.resetResultsState = function() {
    window.renderAirportList(window.allAirports || []);
};

// Initialize modal content saat DOM selesai di load
document.addEventListener('DOMContentLoaded', () => {
    if (resultsList) {
        window.resetResultsState();
    }
});

// Event Listener Search (Debounced)
if (searchInput) {
    searchInput.addEventListener('input', function(e) {
        clearTimeout(window.searchTimeout);
        const query = e.target.value.trim();

        // Jika input kosong atau kurang dari 2 karakter, tampilkan semua bandara lagi
        if (query.length < 2) {
            window.resetResultsState();
            searchSpinner.classList.add('hidden');
            return;
        }

        searchSpinner.classList.remove('hidden');

        // Filter berdasarkan data yang sudah ada di frontend (window.allAirports) 
        // Ini jauh lebih ringan karena tidak perlu nembak API lagi
        window.searchTimeout = setTimeout(() => {
            const filteredData = window.allAirports.filter(airport => {
                const searchStr = query.toLowerCase();
                return airport.city_name.toLowerCase().includes(searchStr) || 
                       airport.airport_name.toLowerCase().includes(searchStr) ||
                       airport.iata_code.toLowerCase().includes(searchStr);
            });
            
            searchSpinner.classList.add('hidden');
            window.renderAirportList(filteredData);
            
        }, 300); // Waktu tunggu dikurangi karena filter lokal lebih cepat
    });
}

// Aksi ketika item dipilih
window.selectDestination = function(id, iata, city, name) {
    document.getElementById('input_' + window.currentDestinationType).value = id;
    document.getElementById('iata_' + window.currentDestinationType).innerText = iata;
    
    const cityEl = document.getElementById('city_' + window.currentDestinationType);
    cityEl.innerText = city;
    cityEl.classList.remove('text-white/50');
    cityEl.classList.add('text-white');

    document.getElementById('name_' + window.currentDestinationType).innerText = name;

    window.closeDestinationModal();
};

window.swapDestinations = function() {
    const fields = ['input', 'iata', 'city', 'name'];
    fields.forEach(prefix => {
        const depElement = document.getElementById(prefix + '_departure');
        const arrElement = document.getElementById(prefix + '_arrival');
        
        if (prefix === 'input') {
            const temp = depElement.value;
            depElement.value = arrElement.value;
            arrElement.value = temp;
        } else {
            const temp = depElement.innerText;
            depElement.innerText = arrElement.innerText;
            arrElement.innerText = temp;
        }
    });
};