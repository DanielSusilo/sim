<x-app-layout>
    <x-slot name="title">Program Studi</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Program Studi</span>
    </x-slot>
    <x-slot name="header">Manajemen Program Studi</x-slot>

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-navy-800">Daftar Program Studi</h2>
                <p class="text-xs text-navy-400 mt-0.5">Kelola kode dan nama program studi yang tersedia di kampus.</p>
            </div>
            <a href="{{ route('prodi.create') }}" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Program Studi</span>
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('prodi.index') }}" class="sim-card p-4">
            <div class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-end">
                <div class="flex-1">
                    <label for="q" class="sim-label">Cari Program Studi</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-navy-400">
                            <x-icon name="search" class="w-4 h-4" />
                        </span>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari berdasarkan kode atau nama program studi..."
                            class="sim-input pl-9"
                        >
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button type="submit" class="sim-btn-primary">Cari</button>
                    @if ($search !== '')
                        <a href="{{ route('prodi.index') }}" class="sim-btn-secondary">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        <div class="sim-card overflow-hidden">
            @if ($prodis->isEmpty())
                <div class="p-12 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-beige-100 text-navy-500 flex items-center justify-center mx-auto">
                        <x-icon name="book-open" class="w-7 h-7" />
                    </div>
                    <h3 class="mt-4 text-base font-bold text-navy-800">Belum ada program studi</h3>
                    <p class="mt-1 text-xs text-navy-400">Tambahkan program studi pertama Anda.</p>
                    <a href="{{ route('prodi.create') }}" class="sim-btn-primary mt-5">
                        <x-icon name="plus" class="w-4 h-4" />
                        Tambah Program Studi
                    </a>
                </div>
            @else
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-navy-700 text-white text-xs uppercase tracking-wider">
                                <th class="px-5 py-3.5 font-semibold">No</th>
                                <th class="px-5 py-3.5 font-semibold">Kode</th>
                                <th class="px-5 py-3.5 font-semibold">Nama Program Studi</th>
                                <th class="px-5 py-3.5 font-semibold">Jumlah Mahasiswa</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200/70 text-sm">
                            @foreach ($prodis as $index => $prodi)
                                <tr class="hover:bg-offwhite/80 transition-colors">
                                    <td class="px-5 py-3.5 text-navy-400 tabular-nums">{{ $prodis->firstItem() + $index }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="sim-badge bg-gold-50 text-gold-600 font-bold">{{ $prodi->kode }}</span>
                                    </td>
                                    <td class="px-5 py-3.5 font-semibold text-navy-800">{{ $prodi->nama }}</td>
                                    <td class="px-5 py-3.5 text-navy-600 tabular-nums">{{ $prodi->mahasiswas_count }} mahasiswa</td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('prodi.edit', $prodi->id) }}" class="p-2 rounded-lg text-gold-600 hover:bg-gold-50" title="Edit">
                                                <x-icon name="pencil" class="w-4 h-4" />
                                            </a>
                                            <button
                                                type="button"
                                                @click="$dispatch('open-confirm-delete-prodi', { url: '{{ route('prodi.destroy', $prodi->id) }}', name: '{{ addslashes($prodi->nama) }}' })"
                                                class="p-2 rounded-lg text-red-600 hover:bg-red-50"
                                                title="Hapus"
                                            >
                                                <x-icon name="trash-2" class="w-4 h-4" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="sm:hidden divide-y divide-beige-200">
                    @foreach ($prodis as $prodi)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <span class="sim-badge bg-gold-50 text-gold-600 font-bold">{{ $prodi->kode }}</span>
                                <span class="text-xs text-navy-400">{{ $prodi->mahasiswas_count }} mahasiswa</span>
                            </div>
                            <h3 class="text-sm font-bold text-navy-800">{{ $prodi->nama }}</h3>
                            <div class="flex justify-end gap-2 pt-2 border-t border-beige-100">
                                <a href="{{ route('prodi.edit', $prodi->id) }}" class="sim-btn-gold py-1.5 px-3 text-xs">Edit</a>
                                <button
                                    type="button"
                                    @click="$dispatch('open-confirm-delete-prodi', { url: '{{ route('prodi.destroy', $prodi->id) }}', name: '{{ addslashes($prodi->nama) }}' })"
                                    class="sim-btn-danger py-1.5 px-3 text-xs"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($prodis->hasPages())
                    <div class="px-5 py-4 border-t border-beige-200 bg-offwhite/50">
                        {{ $prodis->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

    <x-confirm-modal
        name="delete-prodi"
        title="Hapus Program Studi"
        message="Apakah Anda yakin ingin menghapus program studi ini? Mahasiswa yang terkait akan tetap tersimpan tanpa tautan prodi."
        confirmText="Ya, Hapus"
    />
</x-app-layout>
