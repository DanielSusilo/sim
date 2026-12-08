<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-navy-800 tracking-tight">Masuk ke Portal SIM</h1>
        <p class="text-sm text-navy-400 mt-1">Gunakan email dan kata sandi akun akademik Anda.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    @if ($errors->any())
        <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700 flex items-start gap-2.5">
            <x-icon name="alert-circle" class="w-4 h-4 text-red-600 shrink-0 mt-0.5" />
            <div>
                <p class="font-semibold">Gagal masuk ke sistem</p>
                <p class="mt-0.5">{{ $errors->first() }}</p>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input
                id="email"
                class="block w-full"
                type="email"
                name="email"
                :value="old('email')"
                placeholder="nama@sim.ac.id"
                required
                autofocus
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password with Show/Hide Toggle -->
        <div x-data="{ show: false }">
            <x-input-label for="password" value="Kata Sandi" />
            <div class="relative">
                <x-text-input
                    id="password"
                    class="block w-full pr-11"
                    x-bind:type="show ? 'text' : 'password'"
                    name="password"
                    placeholder="Masukkan kata sandi"
                    required
                    autocomplete="current-password"
                />
                <button
                    type="button"
                    @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-navy-400 hover:text-navy-700 focus:outline-none"
                    aria-label="Tampilkan atau sembunyikan kata sandi"
                >
                    <span x-show="!show"><x-icon name="eye" class="w-4 h-4" /></span>
                    <span x-show="show" x-cloak><x-icon name="eye-off" class="w-4 h-4" /></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me & Forgot Password -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="rounded-md border-beige-300 text-navy-700 shadow-sm focus:ring-gold-400"
                    name="remember"
                >
                <span class="ms-2 text-xs font-medium text-navy-600">Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a class="text-xs font-semibold text-gold-600 hover:text-navy-700 transition-colors" href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif
        </div>

        <div class="pt-2">
            <button type="submit" class="sim-btn-primary w-full py-3">
                <span>Masuk</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </button>
        </div>

        @if (Route::has('register'))
            <p class="text-center text-xs text-navy-500 pt-2 border-t border-beige-200">
                Belum memiliki akun mahasiswa?
                <a href="{{ route('register') }}" class="font-bold text-navy-700 hover:text-gold-600 transition-colors">
                    Daftar sekarang
                </a>
            </p>
        @endif
    </form>
</x-guest-layout>
