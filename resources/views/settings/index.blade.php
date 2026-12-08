<x-app-layout>
    <x-slot name="title">Pengaturan</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Pengaturan</span>
    </x-slot>
    <x-slot name="header">Pengaturan Sistem &amp; Akun</x-slot>

    <div class="max-w-3xl space-y-6">
        <div class="sim-card p-6 sm:p-8">
            <h2 class="text-base font-bold text-navy-800">Preferensi &amp; Keamanan Akun</h2>
            <p class="text-xs text-navy-400 mt-1">Ringkasan konfigurasi akun Anda pada Sistem Informasi Mahasiswa.</p>

            <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-navy-400">Role Akses</p>
                    <p class="mt-1.5 text-sm font-bold text-navy-800">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <p class="text-xs font-bold uppercase tracking-wider text-navy-400">Status Akun</p>
                    <p class="mt-1.5 text-sm font-bold text-forest-700">
                        {{ auth()->user()->is_active ? 'Aktif' : 'Nonaktif' }}
                    </p>
                </div>
            </div>

            <div class="mt-6 pt-5 border-t border-beige-200 flex flex-wrap gap-3">
                <a href="{{ route('profile.edit') }}" class="sim-btn-primary">
                    <x-icon name="user" class="w-4 h-4" />
                    <span>Kelola Profil &amp; Kata Sandi</span>
                </a>
                <a href="{{ route('dashboard') }}" class="sim-btn-secondary">
                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
