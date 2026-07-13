<div id="passenger-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div onclick="closePassengerModal()" class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    
    <div class="relative w-[340px] bg-slate-900 border border-white/10 rounded-2xl p-5 shadow-2xl">
        
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <span class="text-white font-bold text-sm">Penumpang & Kelas</span>
            <button type="button" onclick="closePassengerModal()" class="text-white/50 hover:text-red-400 text-xs flex items-center gap-1 transition-colors">
                Tutup <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <!-- Body: Penumpang -->
        <div class="space-y-4 border-b border-white/10 pb-6 mb-6">
            @foreach(['adults' => ['Dewasa', 'Usia 12+'], 'children' => ['Anak-anak', 'Usia 2-11'], 'infants' => ['Bayi', 'Di bawah 2 tahun']] as $key => $labels)
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold text-white">{{ $labels[0] }}</p>
                    <p class="text-[10px] text-white/50">{{ $labels[1] }}</p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="updatePassengerModal('{{ $key }}', -1)" class="w-8 h-8 rounded-full bg-white/5 hover:bg-red-500/10 hover:text-red-400 text-white flex items-center justify-center transition-colors">-</button>
                    <span id="modal_txt_{{ $key }}" class="text-sm font-bold text-white w-6 text-center">
                        {{ $key == 'adults' ? 1 : 0 }}
                    </span>
                    <button type="button" onclick="updatePassengerModal('{{ $key }}', 1)" class="w-8 h-8 rounded-full bg-white/5 hover:bg-red-500/10 hover:text-red-400 text-white flex items-center justify-center transition-colors">+</button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Body: Kelas -->
        <div class="mb-6">
            <p class="text-[10px] font-bold text-white/50 uppercase tracking-widest mb-3">Kelas Kabin</p>
            <div class="grid grid-cols-3 gap-2">
                @foreach(['Ekonomi', 'Business', 'First Class'] as $cls)
                <button type="button" 
                        onclick="selectClassModal('{{ $cls }}', this)" 
                        class="class-btn px-2 py-2.5 rounded-lg text-xs font-bold transition-all border {{ $cls == 'Ekonomi' ? 'bg-red-500/20 border-red-500/50 text-red-500' : 'bg-white/5 border-transparent text-white/50 hover:bg-white/10 hover:text-white' }}">
                    {{ $cls }}
                </button>
                @endforeach
            </div>
        </div>

        <!-- Footer -->
        <button onclick="closePassengerModal()" class="w-full py-3 bg-white hover:bg-red-500 hover:text-white text-black text-sm font-bold rounded-xl transition-all">
            Selesai
        </button>
    </div>
</div>