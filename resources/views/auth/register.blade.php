<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white/10 backdrop-blur-xl border border-white/25 rounded-3xl p-6 md:p-8 shadow-2xl shadow-black/30 my-8">
        
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-extrabold tracking-tight text-white mb-2">
                <i data-lucide="plane-takeoff" class="w-6 h-6 text-red-500"></i>
                <span>Easily<span class="text-red-500"> Travel Fly.</span></span>
            </a>
            <p class="text-xs text-white/60 uppercase tracking-widest font-semibold">Buat Akun Baru Kamu</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="name" class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="user" class="w-3.5 h-3.5 text-red-400"></i> Nama Lengkap
                </label>
                <div class="relative">
                    <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Nama lengkap kamu">
                </div>
                @if($errors->get('name'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('name') }}
                    </span>
                @endif
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-red-400"></i> Email
                </label>
                <div class="relative">
                    <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Alamat email aktif">
                </div>
                @if($errors->get('email'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-red-400"></i> Password
                </label>
                <div class="relative">
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Minimal 8 karakter">
                </div>
                @if($errors->get('password'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-red-400"></i> Konfirmasi Password
                </label>
                <div class="relative">
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Ulangi password kamu">
                </div>
                @if($errors->get('password_confirmation'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('password_confirmation') }}
                    </span>
                @endif
            </div>

            <div class="pt-4">
                <button type="submit" 
                    class="w-full bg-red-500 hover:bg-red-600 active:scale-98 text-white font-bold text-sm py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-red-500/20 flex items-center justify-center gap-2 cursor-pointer group">
                    <span>Daftar Akun</span>
                    <i data-lucide="arrow-right" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
                </button>
            </div>

            <div class="text-center text-xs font-semibold text-white/50 pt-4 border-t border-white/10">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="text-white hover:text-red-400 underline transition-colors pl-1">
                    Masuk di sini
                </a>
            </div>
        </form>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-guest-layout>