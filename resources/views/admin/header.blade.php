<header class="w-full bg-white border-b border-zinc-200 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="text-base font-extrabold tracking-tight text-zinc-900 flex items-center gap-2">
                    <div class="w-8 h-8 bg-red-500 rounded-lg flex items-center justify-center shadow-sm shadow-red-500/20">
                        <i data-lucide="plane-takeoff" class="w-4 h-4 text-white"></i>
                    </div>
                    <span class="font-bold text-zinc-950">Easily<span class="text-red-500"> Travel Fly</span></span>
                </a>
                
                <span class="hidden md:inline text-zinc-200">|</span>
                
                <div class="hidden md:block">
                    <span class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest bg-zinc-50 border border-zinc-200 px-2 py-0.5 rounded-md">Control Center</span>
                </div>
            </div>
            
            <nav class="hidden lg:flex items-center gap-1 sm:gap-1.5 text-xs font-semibold">
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full transition-all duration-200 border
                   {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.order.show') 
                      ? 'bg-red-500 text-white font-bold border-red-500 shadow-xs' 
                      : 'text-zinc-600 bg-white border-transparent hover:bg-zinc-50 hover:text-zinc-950' }}">
                    <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
                    <span>Orders</span>
                </a>

                <a href="{{ route('admin.airlines.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full transition-all duration-200 border
                   {{ request()->routeIs('admin.airlines.index') 
                      ? 'bg-red-500 text-white font-bold border-red-500 shadow-xs' 
                      : 'text-zinc-600 bg-white border-transparent hover:bg-zinc-50 hover:text-zinc-950' }}">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    <span>Airlines</span>
                </a>

                <a href="{{ route('admin.airports.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full transition-all duration-200 border
                   {{ request()->routeIs('admin.airports.index') 
                      ? 'bg-red-500 text-white font-bold border-red-500 shadow-xs' 
                      : 'text-zinc-600 bg-white border-transparent hover:bg-zinc-50 hover:text-zinc-950' }}">
                    <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    <span>Airports</span>
                </a>

                <a href="{{ route('admin.flights.index') }}" 
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-full transition-all duration-200 border
                   {{ request()->routeIs('admin.flights.index') 
                      ? 'bg-red-500 text-white font-bold border-red-500 shadow-xs' 
                      : 'text-zinc-600 bg-white border-transparent hover:bg-zinc-50 hover:text-zinc-950' }}">
                    <i data-lucide="plane" class="w-3.5 h-3.5"></i>
                    <span>Flights & Price</span>
                </a>

                <span class="text-zinc-200 mx-1.5">|</span>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 text-zinc-500 hover:text-red-600 px-3 py-2 rounded-full transition cursor-pointer font-bold">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
                
            </nav>

            <div class="flex lg:hidden items-center">
                <button type="button" onclick="toggleMobileMenu()"
                    class="inline-flex items-center justify-center p-2 rounded-xl text-zinc-500 hover:text-zinc-950 hover:bg-zinc-50 border border-zinc-200/60 transition cursor-pointer">
                    <i data-lucide="menu" id="hamburgerIcon" class="w-5 h-5"></i>
                </button>
            </div>

        </div>
    </div>

    <div id="mobileMenu" class="hidden lg:hidden border-t border-zinc-100 bg-white w-full px-4 py-3 shadow-sm flex flex-col gap-1">
        
        <a href="{{ route('admin.dashboard') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-bold text-xs
           {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.order.show') 
              ? 'bg-red-500 text-white shadow-xs' 
              : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
            <i data-lucide="shopping-bag" class="w-4 h-4"></i>
            <span>Orders</span>
        </a>

        <a href="{{ route('admin.airlines.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-bold text-xs
           {{ request()->routeIs('admin.airlines.index') 
              ? 'bg-red-500 text-white shadow-xs' 
              : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
            <i data-lucide="building-2" class="w-4 h-4"></i>
            <span>Airlines</span>
        </a>

        <a href="{{ route('admin.airports.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-bold text-xs
           {{ request()->routeIs('admin.airports.index') 
              ? 'bg-red-500 text-white shadow-xs' 
              : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
            <i data-lucide="map-pin" class="w-4 h-4"></i>
            <span>Airports</span>
        </a>

        <a href="{{ route('admin.flights.index') }}" 
           class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-bold text-xs
           {{ request()->routeIs('admin.flights.index') 
              ? 'bg-red-500 text-white shadow-xs' 
              : 'text-zinc-600 hover:bg-zinc-50 hover:text-zinc-950' }}">
            <i data-lucide="plane" class="w-4 h-4"></i>
            <span>Flights & Price</span>
        </a>

        <hr class="border-zinc-100 my-1">

        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-zinc-500 hover:text-red-600 hover:bg-red-50/50 transition font-bold text-xs text-left cursor-pointer">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Keluar dari Akun</span>
            </button>
        </form>

    </div>
</header>

<script>
    function toggleMobileMenu() {
        const menu = document.getElementById('mobileMenu');
        const icon = document.getElementById('hamburgerIcon');
        
        if (menu.classList.contains('hidden')) {
            menu.classList.remove('hidden');
            icon.setAttribute('data-lucide', 'x');
        } else {
            menu.classList.add('hidden');
            icon.setAttribute('data-lucide', 'menu');
        }
        
        // Re-render icon Lucide setelah atributnya diubah secara dinamis
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    }
</script>