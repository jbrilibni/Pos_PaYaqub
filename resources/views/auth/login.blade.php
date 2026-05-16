<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-slate-300 mb-2">Email</label>
            <input id="email" class="input-glass" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Masukkan email Anda" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-rose-400 text-sm" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-slate-300 mb-2">Password</label>
            <input id="password" class="input-glass" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-rose-400 text-sm" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between mt-4">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="rounded border-white/20 bg-black/20 text-blue-500 shadow-sm focus:ring-blue-500 focus:ring-offset-0 transition-all" name="remember">
                <span class="ms-2 text-sm text-slate-400">Ingat Saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-sm text-blue-400 hover:text-blue-300 transition-colors" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <div class="pt-4">
            <button type="submit" class="w-full btn-primary py-3 rounded-lg font-bold shadow-lg flex justify-center items-center gap-2">
                Log in
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
            </button>
        </div>
        
        <div class="text-center mt-6 p-4 rounded-lg bg-blue-500/10 border border-blue-500/20">
            <p class="text-xs text-slate-400 font-medium mb-2">Akun Demo:</p>
            <p class="text-sm text-slate-300">Email: <strong class="text-blue-400">admin@pos.com</strong></p>
            <p class="text-sm text-slate-300">Password: <strong class="text-blue-400">password</strong></p>
        </div>
    </form>
</x-guest-layout>
