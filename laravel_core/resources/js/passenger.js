window.paxModal = { adults: 1, children: 0, infants: 0 };
window.flightClassModal = 'Ekonomi';

window.openPassengerModal = function() {
    const modal = document.getElementById('passenger-modal');
    modal.classList.remove('hidden');
    lucide.createIcons();
};

window.closePassengerModal = function() {
    document.getElementById('passenger-modal').classList.add('hidden');
};

window.updatePassengerModal = function(type, change) {
    let newValue = window.paxModal[type] + change;
    
    if (type === 'adults' && newValue < 1) return;
    if (type === 'children' && newValue < 0) return;
    if (type === 'infants' && (newValue < 0 || newValue > window.paxModal.adults)) {
        alert('Jumlah bayi tidak boleh melebihi jumlah dewasa.');
        return;
    }
    
    window.paxModal[type] = newValue;
    document.getElementById('modal_txt_' + type).innerText = newValue;
    document.getElementById('input_' + type).value = newValue;
    updateSummary();
};

window.selectClassModal = function(val, btnElement) {
    window.flightClassModal = val;
    document.getElementById('input_class').value = val;
    
    // Reset semua tombol
    document.querySelectorAll('.class-btn').forEach(btn => {
        btn.classList.remove('bg-red-500/20', 'border-red-500/50', 'text-red-500');
        btn.classList.add('bg-white/5', 'border-transparent', 'text-white/50');
    });
    
    // Set tombol aktif
    btnElement.classList.remove('bg-white/5', 'border-transparent', 'text-white/50', 'hover:bg-white/10', 'hover:text-white');
    btnElement.classList.add('bg-red-500/20', 'border-red-500/50', 'text-red-500');
    
    updateSummary();
};

function updateSummary() {
    const total = window.paxModal.adults + window.paxModal.children + window.paxModal.infants;
    document.getElementById('summary_passenger_class').innerText = `${total} Penumpang, ${window.flightClassModal}`;
}