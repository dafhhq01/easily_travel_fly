{{-- <x-guest-layout>
    <div
        class="w-full max-w-md mx-auto bg-white/10 backdrop-blur-xl border border-white/25 rounded-3xl p-6 md:p-8 shadow-2xl shadow-black/30 my-8">

        <div class="text-center mb-6">
            <a href="{{ route('home') }}"
                class="inline-flex items-center gap-2 text-2xl font-extrabold tracking-tight text-white mb-2">
                <i data-lucide="plane-takeoff" class="w-6 h-6 text-red-500"></i>
                <span>Easily<span class="text-red-500"> Travel Fly.</span></span>
            </a>
            <p class="text-xs text-white/60 uppercase tracking-widest font-semibold">Pulihkan Akses Akun</p>
        </div>

        <div class="mb-6 text-xs text-white/70 text-center leading-relaxed">
            {{ __('Lupa password? Tidak masalah. Masukkan email kamu dan kami akan mengirimkan tautan reset password agar kamu bisa membuat yang baru.') }}
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-center text-sm text-green-400" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div class="flex flex-col gap-1.5">
                <label for="email"
                    class="text-[10px] font-bold text-white/70 uppercase tracking-wider flex items-center gap-1.5 px-1">
                    <i data-lucide="mail" class="w-3.5 h-3.5 text-red-400"></i> Email Terdaftar
                </label>
                <div class="relative">
                    <input id="email" type="email" name="email" :value="old('email')" required autofocus
                        class="w-full bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm font-semibold text-white outline-none hover:bg-white/20 focus:bg-slate-900 focus:border-red-500/40 focus:ring-4 focus:ring-red-500/5 transition-all duration-300 placeholder-white/30"
                        placeholder="Alamat email kamu">
                </div>
                @if($errors->get('email'))
                    <span class="text-xs font-semibold text-red-400 px-1 mt-1 flex items-center gap-1">
                        <i data-lucide="alert-circle" class="w-3 h-3"></i> {{ $errors->first('email') }}
                    </span>
                @endif
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-red-500 hover:bg-red-600 active:scale-98 text-white font-bold text-sm py-3.5 rounded-xl transition-all duration-300 shadow-lg shadow-red-500/20 flex items-center justify-center gap-2 cursor-pointer group">
                    <span>Kirim Tautan Reset</span>
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="text-center text-xs font-semibold text-white/50 pt-4 border-t border-white/10">
                <a href="{{ route('login') }}" class="text-white hover:text-red-400 underline transition-colors">
                    Kembali ke halaman masuk
                </a>
            </div>
        </form>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-guest-layout> --}}




<x-guest-layout>
    <div class="w-full max-w-md mx-auto bg-white/10 backdrop-blur-xl border border-white/25 rounded-3xl p-6 md:p-8 shadow-2xl shadow-black/30 my-8">
        
        <div class="text-center mb-6">
            <h2 class="text-2xl font-extrabold text-white">Lupa Password?</h2>
            <p class="text-xs text-white/60 mt-2">Jangan khawatir, kami siap membantu.</p>
        </div>

        <div class="mb-6 text-sm text-white/80 text-center leading-relaxed">
            Untuk keamanan, saat ini layanan reset password dilakukan melalui admin kami. Silakan hubungi kami via WhatsApp untuk memulihkan akses akun Anda.
        </div>

        <!-- Tombol WhatsApp -->
        <a href="https://wa.me/{{ config('services.admin_wa_number') }}?text=Halo%20Admin%20EasilyTravel,%20saya%20ingin%20reset%20password%20akun%20saya.%20Mohon%20bantuannya." 
           target="_blank"
           class="w-full bg-green-500 hover:bg-green-600 active:scale-98 text-white font-bold text-sm py-4 rounded-xl transition-all duration-300 shadow-lg shadow-green-500/20 flex items-center justify-center gap-2 cursor-pointer group">
           <i data-lucide="message-circle" class="w-5 h-5"></i>
           <span>Hubungi Admin via WA</span>
        </a>

        <div class="text-center text-xs font-semibold text-white/50 mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('login') }}" class="text-white hover:text-red-400 underline transition-colors">
                Kembali ke halaman masuk
            </a>
        </div>
    </div>

    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
</x-guest-layout>