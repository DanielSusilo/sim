<x-app-layout>
    <x-slot name="title">Edit Program Studi</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('prodi.index') }}" class="hover:text-navy-700">Program Studi</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Edit</span>
    </x-slot>
    <x-slot name="header">Edit Program Studi</x-slot>

    <div class="max-w-xl">
        <div class="sim-card p-6 sm:p-8">
            <form action="{{ route('prodi.update', $prodi->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <x-input-label for="kode" value="Kode Program Studi" />
                    <x-text-input id="kode" name="kode" type="text" :value="old('kode', $prodi->kode)" required />
                    <x-input-error :messages="$errors->get('kode')" class="mt-1.5" />
                </div>

                <div>
                    <x-input-label for="nama" value="Nama Program Studi" />
                    <x-text-input id="nama" name="nama" type="text" :value="old('nama', $prodi->nama)" required />
                    <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-beige-200">
                    <a href="{{ route('prodi.index') }}" class="sim-btn-secondary">Batal</a>
                    <button type="submit" class="sim-btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
