// ==========================================
// UNIVERSAL CUSTOM CALENDAR ENGINE
// ==========================================

// Storage global untuk menampung state setiap kalender berdasarkan 'type'
window.allCalStates = {};

const monthNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
const fullMonthNames = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

window.toggleModal = function (type) {
    const trigger = document.getElementById(`${type}_trigger`);
    // Cegah buka jika sedang disabled (misal mode sekali jalan)
    if (trigger && trigger.classList.contains('cursor-not-allowed')) return;

    // Inisialisasi state jika belum ada untuk type ini
    if (!window.allCalStates[type]) {
        let defaultMinDate = new Date();
        defaultMinDate.setHours(0, 0, 0, 0);

        window.allCalStates[type] = {
            date: new Date(),
            selected: null,
            minDate: defaultMinDate, // Default: hari ini. Nanti bisa di-null-kan untuk tanggal lahir
            view: 'days'
        };
    }

    const modal = document.getElementById(`modal_${type}`);

    // Trik Teleportasi: Pindahkan modal ke body agar tidak tertutup elemen lain
    if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
    }

    modal.classList.remove('hidden');
    window.allCalStates[type].view = 'days';
    window.renderCalendar(type);
};

window.closeModal = function (type) {
    document.getElementById(`modal_${type}`).classList.add('hidden');
};

window.switchView = function (type, targetView) {
    window.allCalStates[type].view = targetView;
    window.renderCalendar(type);
};

window.renderCalendar = function (type) {
    const state = window.allCalStates[type];

    // Reset semua view menjadi hidden
    ['days', 'months', 'years'].forEach(v => {
        const el = document.getElementById(`view_${v}_${type}`);
        if (el) el.classList.add('hidden');
        if (el) el.classList.remove('block', 'grid');
    });

    if (state.view === 'days') window.renderDays(type);
    else if (state.view === 'months') window.renderMonths(type);
    else if (state.view === 'years') window.renderYears(type);
};

window.renderDays = function (type) {
    const state = window.allCalStates[type];
    document.getElementById(`view_days_${type}`).classList.replace('hidden', 'block');

    const title = document.getElementById(`nav_title_${type}`);
    title.innerText = `${fullMonthNames[state.date.getMonth()]} ${state.date.getFullYear()}`;
    title.onclick = () => window.switchView(type, 'months');

    const year = state.date.getFullYear();
    const month = state.date.getMonth();

    let firstDay = new Date(year, month, 1).getDay();
    firstDay = firstDay === 0 ? 6 : firstDay - 1;
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    const container = document.getElementById(`days_grid_${type}`);
    container.innerHTML = '';

    for (let i = 0; i < firstDay; i++) {
        container.innerHTML += `<div></div>`;
    }

    for (let i = 1; i <= daysInMonth; i++) {
        const thisDate = new Date(year, month, i);
        thisDate.setHours(0, 0, 0, 0);

        // Jika minDate null (seperti untuk tgl lahir), tidak ada tanggal masa lalu yang dilarang
        let isPast = state.minDate !== null && thisDate < state.minDate;
        let isSelected = state.selected && thisDate.getTime() === state.selected.getTime();
        let baseClass = "w-8 h-8 mx-auto flex items-center justify-center rounded-full text-xs transition-all";

        if (isPast) {
            container.innerHTML += `<div class="${baseClass} text-white/20 cursor-not-allowed">${i}</div>`;
        } else if (isSelected) {
            container.innerHTML += `<button type="button" onclick="window.processSelection('${type}', ${year}, ${month}, ${i})" class="${baseClass} bg-red-600 text-white font-bold shadow-md shadow-red-600/30">${i}</button>`;
        } else {
            container.innerHTML += `<button type="button" onclick="window.processSelection('${type}', ${year}, ${month}, ${i})" class="${baseClass} text-white hover:bg-white/10 cursor-pointer">${i}</button>`;
        }
    }
};

window.renderMonths = function (type) {
    const state = window.allCalStates[type];
    const container = document.getElementById(`view_months_${type}`);
    container.classList.replace('hidden', 'grid');

    const title = document.getElementById(`nav_title_${type}`);
    title.innerText = state.date.getFullYear();
    title.onclick = () => window.switchView(type, 'years');

    container.innerHTML = '';
    const currentMonth = state.date.getMonth();

    monthNames.forEach((mName, index) => {
        let isSelected = index === currentMonth;
        let classes = isSelected
            ? "bg-red-600 text-white font-bold shadow-md shadow-red-600/30"
            : "text-white hover:bg-white/10";

        container.innerHTML += `
            <button type="button" onclick="window.setMonth('${type}', ${index})" class="py-3 rounded-xl text-sm transition-all ${classes}">
                ${mName}
            </button>`;
    });
};

window.renderYears = function (type) {
    const state = window.allCalStates[type];
    const container = document.getElementById(`view_years_${type}`);
    container.classList.replace('hidden', 'grid');

    const currentYear = state.date.getFullYear();
    const startYear = currentYear - 5;

    const title = document.getElementById(`nav_title_${type}`);
    title.innerText = `${startYear} - ${startYear + 11}`;
    title.onclick = null;

    container.innerHTML = '';

    for (let i = 0; i < 12; i++) {
        let y = startYear + i;
        let isSelected = y === currentYear;
        let classes = isSelected
            ? "bg-red-600 text-white font-bold shadow-md shadow-red-600/30"
            : "text-white hover:bg-white/10";

        container.innerHTML += `
            <button type="button" onclick="window.setYear('${type}', ${y})" class="py-3 rounded-xl text-sm transition-all ${classes}">
                ${y}
            </button>`;
    }
};

window.navPrev = function (type) {
    const state = window.allCalStates[type];
    if (state.view === 'days') state.date.setMonth(state.date.getMonth() - 1);
    else if (state.view === 'months') state.date.setFullYear(state.date.getFullYear() - 1);
    else if (state.view === 'years') state.date.setFullYear(state.date.getFullYear() - 12);
    window.renderCalendar(type);
};

window.navNext = function (type) {
    const state = window.allCalStates[type];
    if (state.view === 'days') state.date.setMonth(state.date.getMonth() + 1);
    else if (state.view === 'months') state.date.setFullYear(state.date.getFullYear() + 1);
    else if (state.view === 'years') state.date.setFullYear(state.date.getFullYear() + 12);
    window.renderCalendar(type);
};

window.setMonth = function (type, monthIndex) {
    window.allCalStates[type].date.setMonth(monthIndex);
    window.switchView(type, 'days');
};

window.setYear = function (type, year) {
    window.allCalStates[type].date.setFullYear(year);
    window.switchView(type, 'months');
};

window.quickSelect = function (type, daysToAdd) {
    let d = new Date();
    d.setDate(d.getDate() + daysToAdd);
    if (window.allCalStates[type].minDate === null || d >= window.allCalStates[type].minDate) {
        window.processSelection(type, d.getFullYear(), d.getMonth(), d.getDate());
    }
};

window.processSelection = function (type, year, month, day) {
    const selectedDate = new Date(year, month, day);
    selectedDate.setHours(0, 0, 0, 0);
    window.allCalStates[type].selected = selectedDate;

    // Update Tampilan Visual (Jika Ada)
    const displayEl = document.getElementById(`${type}_display`);
    if (displayEl) {
        displayEl.innerText = `${String(day).padStart(2, '0')} ${monthNames[month]} ${year}`;
        displayEl.classList.replace('text-white/70', 'text-white');
        displayEl.classList.replace('font-normal', 'font-bold');
    }

    // Update Hidden Input untuk Database (Jika Ada)
    const inputEl = document.getElementById(`${type}_date`);
    if (inputEl) {
        const m = String(month + 1).padStart(2, '0');
        const d = String(day).padStart(2, '0');
        inputEl.value = `${year}-${m}-${d}`;
    }

    // 🔥 CALLBACK UNIVERSAL: Eksekusi script khusus halaman (jika ada)
    if (typeof window.onDateSelected === 'function') {
        window.onDateSelected(type, selectedDate);
    }

    window.closeModal(type);
};