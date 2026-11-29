<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white/10 backdrop-blur-xl border border-white/25 rounded-3xl p-6 md:p-8 shadow-2xl shadow-black/30">
        
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-extrabold tracking-tight text-white mb-2">
                <i data-lucide="plane-takeoff" class="w-6 h-6 text-red-500"></i>
                <span>Easily<span class="text-red-500"> Travel Fly.</span></span>
            </a>
            <p class="text-xs text-white/60 uppercase tracking-widest font-semibold">Selamat Datang Kembali</p>
        </div>

        <x-auth-session-status class="mb-4 text-sm font-semibold text-green-400 bg-green-500/10 p-3 rounded-xl border border-green-500/20" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-red-400"></i> Email
                </label>
                <div class="relative group">
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Masukkan alamat email">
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
                <div class="relative group">
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="••••••••">
                </div>
                @if($errors->get('password'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('password') }}
                    </span>
                @endif
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer select-none group">
                    <input id="remember_me" type="checkbox" name="remember" 
                        class="rounded-sm border-white/30 bg-white/10 text-red-500 focus:ring-0 focus:ring-offset-0 transition cursor-pointer w-4 h-4">
                    <span class="ms-2 font-semibold text-white/70 group-hover:text-white transition-colors">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="font-bold text-red-400 hover:text-red-300 transition-colors duration-300" href="{{ route('password.request') }}">
                        Lupa password?
                    </a>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit" 
                    class="w-full bg-red-500 hover:bg-red-600 active:scale-98 text-white font-bold text-sm py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-red-500/20 flex items-center justify-center gap-2 cursor-pointer group">
                    <span>Masuk ke Akun</span>
                    <i data-lucide="log-in" class="w-4 h-4 group-hover:translate-x-0.5 transition-transform"></i>
                </button>
            </div>

            <div class="text-center text-xs font-semibold text-white/50 pt-4 border-t border-white/10">
                Belum punya akun? 
                <a href="{{ route('register') }}" class="text-white hover:text-red-400 underline transition-colors pl-1">
                    Daftar sekarang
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