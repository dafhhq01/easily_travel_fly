@props(['variant' => 'transparent'])

<nav id="navbar"
    class="w-full fixed top-0 left-0 z-50 h-14 md:h-16 transition-all duration-300 flex items-center
    {{ $variant === 'white' ? 'bg-white border-b border-zinc-200 shadow-xs' : 'bg-transparent border-b border-transparent' }}">
    
    <div class="w-full max-w-7xl mx-auto px-4 md:px-12 flex items-center justify-between">
        
        <a href="{{ route('home') }}"
            class="text-base md:text-xl font-extrabold tracking-tight text-white flex items-center gap-2 transition-colors duration-300 nav-text">

            <!-- Gambar Logo -->
            <div class="w-8 h-8 md:w-9 md:h-9 rounded-lg overflow-hidden shadow-xs border border-white/30 bg-white">
                <img src="{{ asset('storage/logos/logo.jpeg') }}" alt="Logo Maskapai"
                    class="w-full h-full object-cover">
            </div>

            <!-- Teks Logo (Kata 'Travel Fly' di-set agar tetap merah walau di-scroll) -->
            <span>Easily Travel Fly</span>
        </a>

        <div class="flex items-center gap-2 md:gap-3 text-xs md:text-sm font-semibold">
            
            @if(!request()->routeIs('home'))
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 md:px-4 md:py-2 rounded-full transition-all duration-300 shadow-xs nav-search-btn
                   {{ $variant === 'white' ? 'bg-zinc-100 text-zinc-700 border border-zinc-200/60 hover:bg-zinc-950 hover:text-white' : 'bg-white/10 text-white border border-white/20 backdrop-blur-md hover:bg-white hover:text-black hover:border-white' }}">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-red-500"></i>
                    <span class="hidden sm:inline">Ubah Pencarian</span>
                </a>
            @endif

            @auth
                <a href="{{ route('dashboard') }}"
                    class="btn-dashboard px-4 py-2 md:px-5 md:py-2.5 rounded-full transition-all duration-300 flex items-center gap-1.5 shadow-xs
                    {{ $variant === 'white' ? 'bg-zinc-100 text-zinc-700 border border-zinc-200/60 hover:bg-zinc-950 hover:text-white' : 'bg-white/30 text-white border border-white/40 backdrop-blur-md hover:bg-white hover:text-black' }}">
                    <i data-lucide="layout-dashboard" class="w-3.5 h-3.5 md:w-4 md:h-4"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="btn-masuk hidden md:block px-5 py-2 rounded-full transition-all duration-300 shadow-xs
                    {{ $variant === 'white' ? 'bg-zinc-100 text-zinc-700 border border-zinc-200/60 hover:bg-zinc-950 hover:text-white' : 'bg-white/20 text-white border border-white/30 backdrop-blur-md hover:bg-white hover:text-slate-950 hover:border-white' }}">
                    Masuk
                </a>

                <a href="{{ route('register') }}"
                    class="bg-white text-slate-950 px-4 py-2 text-[11px] md:text-sm md:px-6 md:py-2 rounded-full shadow-md hover:text-white hover:bg-red-600 transition-all duration-300 flex items-center gap-1 md:gap-1.5">
                    <span>Daftar</span>
                    <i data-lucide="arrow-right" class="w-3 h-3 md:w-3.5 md:h-3.5"></i>
                </a>
            @endauth
        </div>
    </div>
</nav>