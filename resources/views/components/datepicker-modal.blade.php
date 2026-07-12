@props(['type', 'label', 'disabled' => false])

<div class="relative date-picker-container w-full h-full">
    <input type="hidden" name="{{ $type }}_date" id="{{ $type }}_date" {{ $disabled ? 'disabled' : 'required' }}>

    <div id="{{ $type }}_trigger" onclick="toggleModal('{{ $type }}')"
        class="flex flex-col justify-center px-4 py-3 bg-white/5 rounded-2xl border border-white/10 backdrop-blur-md transition-all duration-300 w-full h-full 
        {{ $disabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:bg-white/10' }}">
        <div class="flex items-center gap-1.5 mb-1">
            <i data-lucide="calendar" class="w-3.5 h-3.5 text-white/50"></i>
            <label class="text-[10px] font-bold text-white/50 uppercase tracking-widest cursor-pointer">
                {{ $label }}
            </label>
        </div>
        <div id="{{ $type }}_display" class="text-sm font-normal text-white/70">Pilih tanggal</div>
    </div>

    <div id="modal_{{ $type }}" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity">
        <div class="absolute inset-0" onclick="closeModal('{{ $type }}')"></div>

        <div class="relative w-[340px] bg-slate-900 border border-white/10 rounded-2xl p-5 shadow-2xl">
            <div class="flex justify-between items-center mb-4">
                <span class="text-white font-bold text-sm">Tanggal {{ $label }}</span>
                <button type="button" onclick="closeModal('{{ $type }}')" class="text-white/50 hover:text-white text-xs flex items-center gap-1 transition-colors">
                    Tutup <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="flex justify-between items-center mb-4">
                <button type="button" onclick="navPrev('{{ $type }}')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/10 text-white transition-colors">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </button>
                <div id="nav_title_{{ $type }}" class="text-sm font-bold text-white hover:text-red-500 cursor-pointer transition-colors select-none">
                    </div>
                <button type="button" onclick="navNext('{{ $type }}')" class="w-8 h-8 flex items-center justify-center rounded-full hover:bg-white/10 text-white transition-colors">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </button>
            </div>

            <div id="view_days_{{ $type }}" class="block">
                <div class="grid grid-cols-7 gap-1 text-center mb-2">
                    <div class="text-[10px] font-bold text-white/50">Sen</div>
                    <div class="text-[10px] font-bold text-white/50">Sel</div>
                    <div class="text-[10px] font-bold text-white/50">Rab</div>
                    <div class="text-[10px] font-bold text-white/50">Kam</div>
                    <div class="text-[10px] font-bold text-white/50">Jum</div>
                    <div class="text-[10px] font-bold text-white/50">Sab</div>
                    <div class="text-[10px] font-bold text-white/50">Min</div>
                </div>
                <div id="days_grid_{{ $type }}" class="grid grid-cols-7 gap-y-2 gap-x-1 text-center"></div>
                
                <div class="flex justify-between gap-2 mt-5">
                    <button type="button" onclick="quickSelect('{{ $type }}', 0)" class="flex-1 bg-white/5 hover:bg-white/10 text-white text-xs py-2.5 rounded-full transition-colors">Hari ini</button>
                    <button type="button" onclick="quickSelect('{{ $type }}', 1)" class="flex-1 bg-white/5 hover:bg-white/10 text-white text-xs py-2.5 rounded-full transition-colors">Besok</button>
                    <button type="button" onclick="quickSelect('{{ $type }}', 7)" class="flex-1 bg-white/5 hover:bg-white/10 text-white text-xs py-2.5 rounded-full transition-colors">+7 Hari</button>
                </div>
            </div>

            <div id="view_months_{{ $type }}" class="hidden grid-cols-3 gap-3 text-center mb-2">
                </div>

            <div id="view_years_{{ $type }}" class="hidden grid-cols-3 gap-3 text-center mb-2">
                </div>
        </div>
    </div>
</div>