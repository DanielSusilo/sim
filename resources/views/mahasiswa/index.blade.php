<x-app-layout>
    <x-slot name="title">Data Mahasiswa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Data Mahasiswa</span>
    </x-slot>
    <x-slot name="header">Data Mahasiswa</x-slot>

    <div class="space-y-6">
        <!-- Header & Action -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-navy-800">
                    {{ auth()->user()->isMahasiswa() ? 'Informasi Akademik Mahasiswa' : 'Daftar Mahasiswa Terdaftar' }}
                </h2>
                <p class="text-xs text-navy-400 mt-0.5">
                    {{ auth()->user()->isMahasiswa() ? 'Menampilkan data akademik pribadi Anda.' : 'Kelola data mahasiswa, pencarian, dan filter program studi.' }}
                </p>
            </div>
            @if (auth()->user()->isStaff())
                <a href="{{ route('mahasiswa.create') }}" class="sim-btn-primary shrink-0">
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>Tambah Mahasiswa</span>
                </a>
            @endif
        </div>

        <!-- Search & Filter Bar (Staff Only) -->
        @if (auth()->user()->isStaff())
            <form method="GET" action="{{ route('mahasiswa.index') }}" class="sim-card p-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-5">
                        <label for="q" class="sim-label">Cari NIM / Nama</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-navy-400">
                                <x-icon name="search" class="w-4 h-4" />
                            </span>
                            <input
                                type="text"
                                id="q"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Ketik NIM atau nama mahasiswa..."
                                class="sim-input pl-9"
                            >
                        </div>
                    </div>

                    <div class="lg:col-span-3">
                        <label for="prodi_id" class="sim-label">Program Studi</label>
                        <select id="prodi_id" name="prodi_id" class="sim-input">
                            <option value="">Semua Program Studi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id }}" @selected((string) $prodiId === (string) $prodi->id)>
                                    {{ $prodi->kode }} — {{ $prodi->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2">
                        <label for="angkatan" class="sim-label">Angkatan</label>
                        <select id="angkatan" name="angkatan" class="sim-input">
                            <option value="">Semua</option>
                            @foreach ($angkatans as $thn)
                                <option value="{{ $thn }}" @selected((string) $angkatan === (string) $thn)>
                                    {{ $thn }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button type="submit" class="sim-btn-primary w-full">Filter</button>
                        @if ($search !== '' || $prodiId !== '' || $angkatan !== '')
                            <a href="{{ route('mahasiswa.index') }}" class="sim-btn-secondary px-3" title="Reset Filter">
                                <x-icon name="x" class="w-4 h-4" />
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        @endif

        <!-- Responsive Table Card -->
        <div class="sim-card overflow-hidden">
            @if ($mahasiswa->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-beige-100 text-navy-500 flex items-center justify-center mx-auto">
                        <x-icon name="graduation-cap" class="w-7 h-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-navy-800">Belum ada data mahasiswa</h3>
                    <p class="mt-1 text-xs text-navy-400 max-w-sm mx-auto">
                        {{ $search !== '' || $prodiId !== '' || $angkatan !== '' ? 'Tidak ditemukan mahasiswa yang sesuai dengan kriteria pencarian.' : 'Data mahasiswa masih kosong.' }}
                    </p>
                    @if (auth()->user()->isStaff())
                        <a href="{{ route('mahasiswa.create') }}" class="sim-btn-primary mt-5">
                            <x-icon name="plus" class="w-4 h-4" />
                            Tambah Mahasiswa
                        </a>
                    @endif
                </div>
            @else
                <!-- Desktop Table -->
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-navy-700 text-white text-xs uppercase tracking-wider">
                                <th class="px-5 py-3.5 font-semibold">No</th>
                                <th class="px-5 py-3.5 font-semibold">NIM</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Lengkap</th>
                                <th class="px-5 py-3.5 font-semibold">Program Studi</th>
                                <th class="px-5 py-3.5 font-semibold">Angkatan</th>
                                <th class="px-5 py-3.5 font-semibold">Email</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200/70 text-sm">
                            @foreach ($mahasiswa as $index => $mhs)
                                <tr class="hover:bg-offwhite/80 transition-colors">
                                    <td class="px-5 py-3.5 text-navy-400 tabular-nums">
                                        {{ $mahasiswa->firstItem() + $index }}
                                    </td>
                                    <td class="px-5 py-3.5 font-bold text-navy-800 tabular-nums whitespace-nowrap">
                                        {{ $mhs->nim }}
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-navy-800">
                                        {{ $mhs->nama }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="sim-badge bg-beige-100 text-navy-700">
                                            {{ $mhs->nama_prodi }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-navy-600 tabular-nums">
                                        {{ $mhs->angkatan ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-navy-500">
                                        {{ $mhs->email ?? '-' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a
                                                href="{{ route('mahasiswa.show', $mhs->id) }}"
                                                class="p-2 rounded-lg text-navy-600 hover:bg-beige-100 transition-colors"
                                                title="Detail"
                                            >
                                                <x-icon name="eye" class="w-4 h-4" />
                                            </a>
                                            @if (auth()->user()->isStaff())
                                                <a
                                                    href="{{ route('mahasiswa.edit', $mhs->id) }}"
                                                    class="p-2 rounded-lg text-gold-600 hover:bg-gold-50 transition-colors"
                                                    title="Edit"
                                                >
                                                    <x-icon name="pencil" class="w-4 h-4" />
                                                </a>
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-confirm-delete-mahasiswa', { url: '{{ route('mahasiswa.destroy', $mhs->id) }}', name: '{{ addslashes($mhs->nama) }}' })"
                                                    class="p-2 rounded-lg text-red-600 hover:bg-red-50 transition-colors"
                                                    title="Hapus"
                                                >
                                                    <x-icon name="trash-2" class="w-4 h-4" />
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Card View -->
                <div class="md:hidden divide-y divide-beige-200">
                    @foreach ($mahasiswa as $mhs)
                        <div class="p-4 space-y-3">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="text-xs font-bold text-gold-600 tabular-nums">{{ $mhs->nim }}</span>
                                    <h3 class="text-sm font-bold text-navy-800">{{ $mhs->nama }}</h3>
                                    <p class="text-xs text-navy-500 mt-0.5">{{ $mhs->nama_prodi }} • Angkatan {{ $mhs->angkatan ?? '-' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-beige-100">
                                <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="sim-btn-secondary py-1.5 px-3 text-xs">
                                    Detail
                                </a>
                                @if (auth()->user()->isStaff())
                                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="sim-btn-gold py-1.5 px-3 text-xs">
                                        Edit
                                    </a>
                                    <button
                                        type="button"
                                        @click="$dispatch('open-confirm-delete-mahasiswa', { url: '{{ route('mahasiswa.destroy', $mhs->id) }}', name: '{{ addslashes($mhs->nama) }}' })"
                                        class="sim-btn-danger py-1.5 px-3 text-xs"
                                    >
                                        Hapus
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($mahasiswa->hasPages())
                    <div class="px-5 py-4 border-t border-beige-200 bg-offwhite/50">
                        {{ $mahasiswa->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    @if (auth()->user()->isStaff())
        <x-confirm-modal
            name="delete-mahasiswa"
            title="Hapus Data Mahasiswa"
            message="Apakah Anda yakin ingin menghapus data mahasiswa ini? Tindakan ini tidak dapat dibatalkan."
            confirmText="Ya, Hapus"
        />
    @endif
</x-app-layout>
