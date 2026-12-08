<x-app-layout>
    <x-slot name="title">Detail Mahasiswa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('mahasiswa.index') }}" class="hover:text-navy-700">Data Mahasiswa</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Detail</span>
    </x-slot>
    <x-slot name="header">Detail Mahasiswa</x-slot>

    <div class="max-w-3xl space-y-6">
        <div class="sim-card overflow-hidden">
            <!-- Header Banner -->
            <div class="bg-navy-700 text-white p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gold-400/20 border border-gold-400/40 text-gold-300 flex items-center justify-center text-lg font-extrabold shrink-0">
                        {{ strtoupper(substr($mahasiswa->nama, 0, 2)) }}
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-gold-300">
                            <x-icon name="hash" class="w-3.5 h-3.5" />
                            NIM {{ $mahasiswa->nim }}
                        </span>
                        <h2 class="text-xl font-extrabold mt-0.5">{{ $mahasiswa->nama }}</h2>
                        <p class="text-xs text-navy-200 mt-0.5">{{ $mahasiswa->nama_prodi }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="sim-btn-gold">
                            <x-icon name="pencil" class="w-4 h-4" />
                            <span>Edit</span>
                        </a>
                    @endif
                    <a href="{{ route('mahasiswa.index') }}" class="sim-btn-secondary">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        <span>Kembali</span>
                    </a>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="p-6 sm:p-8 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-navy-400">
                        <x-icon name="book-open" class="w-4 h-4 text-gold-500" />
                        <span>Program Studi</span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-navy-800">{{ $mahasiswa->nama_prodi }}</p>
                </div>

                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-navy-400">
                        <x-icon name="calendar" class="w-4 h-4 text-gold-500" />
                        <span>Angkatan</span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-navy-800">{{ $mahasiswa->angkatan ?? '-' }}</p>
                </div>

                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-navy-400">
                        <x-icon name="mail" class="w-4 h-4 text-gold-500" />
                        <span>Email Akademik</span>
                    </div>
                    <p class="mt-2 text-sm font-bold text-navy-800 break-all">{{ $mahasiswa->email ?? '-' }}</p>
                </div>

                <div class="p-4 rounded-2xl bg-offwhite border border-beige-200/80">
                    <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-navy-400">
                        <x-icon name="map-pin" class="w-4 h-4 text-gold-500" />
                        <span>Alamat</span>
                    </div>
                    <p class="mt-2 text-sm font-semibold text-navy-700 leading-relaxed">{{ $mahasiswa->alamat ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
