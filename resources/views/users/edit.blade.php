<x-app-layout>
    <x-slot name="title">Edit Pengguna</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('users.index') }}" class="hover:text-navy-700">Manajemen Pengguna</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Edit</span>
    </x-slot>
    <x-slot name="header">Edit Pengguna</x-slot>

    <div class="max-w-2xl">
        <div class="sim-card p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-beige-200">
                <h2 class="text-lg font-bold text-navy-800">{{ $user->name }}</h2>
                <p class="text-xs text-navy-400 mt-0.5">Ubah informasi akun, role, dan status aktif.</p>
            </div>

            <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="name" value="Nama Lengkap" />
                    <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="email" value="Email" />
                    <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="role" value="Role Pengguna" />
                        <select id="role" name="role" class="sim-input" required>
                            @foreach (\App\Models\User::ROLES as $r)
                                <option value="{{ $r }}" @selected(old('role', $user->role) === $r)>{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="is_active" value="Status Akun" />
                        <select id="is_active" name="is_active" class="sim-input" required>
                            <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Aktif</option>
                            <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Nonaktif</option>
                        </select>
                        <x-input-error :messages="$errors->get('is_active')" class="mt-1.5" />
                    </div>
                </div>

                <div class="pt-4 border-t border-beige-200 space-y-4">
                    <p class="text-xs font-semibold text-navy-500">Reset Kata Sandi (Opsional — kosongkan jika tidak ingin mengubah)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <x-input-label for="password" value="Kata Sandi Baru" />
                            <x-text-input id="password" name="password" type="password" autocomplete="new-password" />
                            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                        </div>
                        <div>
                            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
                            <x-text-input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-beige-200">
                    <a href="{{ route('users.index') }}" class="sim-btn-secondary">Kembali</a>
                    <button type="submit" class="sim-btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
