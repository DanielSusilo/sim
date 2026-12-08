<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-xl font-extrabold text-navy-800 tracking-tight">Registrasi Akun Mahasiswa</h1>
        <p class="text-sm text-navy-400 mt-1">Buat akun baru untuk mengakses portal akademik SIM.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input
                id="name"
                class="block w-full"
                type="text"
                name="name"
                :value="old('name')"
                placeholder="Contoh: Raka Pratama"
                required
                autofocus
                autocomplete="name"
            />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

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
                autocomplete="username"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div x-data="{ show: false }">
            <x-input-label for="password" value="Kata Sandi" />
            <div class="relative">
                <x-text-input
                    id="password"
                    class="block w-full pr-11"
                    x-bind:type="show ? 'text' : 'password'"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    autocomplete="new-password"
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

        <!-- Confirm Password -->
        <div x-data="{ show: false }">
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <div class="relative">
                <x-text-input
                    id="password_confirmation"
                    class="block w-full pr-11"
                    x-bind:type="show ? 'text' : 'password'"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                    autocomplete="new-password"
                />
                <button
                    type="button"
                    @click="show = !show"
                    class="absolute inset-y-0 right-0 px-3 flex items-center text-navy-400 hover:text-navy-700 focus:outline-none"
                    aria-label="Tampilkan atau sembunyikan konfirmasi kata sandi"
                >
                    <span x-show="!show"><x-icon name="eye" class="w-4 h-4" /></span>
                    <span x-show="show" x-cloak><x-icon name="eye-off" class="w-4 h-4" /></span>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <button type="submit" class="sim-btn-primary w-full py-3">
                <span>Daftar Akun</span>
                <x-icon name="arrow-right" class="w-4 h-4" />
            </button>
        </div>

        <p class="text-center text-xs text-navy-500 pt-2 border-t border-beige-200">
            Sudah memiliki akun?
            <a href="{{ route('login') }}" class="font-bold text-navy-700 hover:text-gold-600 transition-colors">
                Masuk di sini
            </a>
        </p>
    </form>
</x-guest-layout>
