<x-app-layout>
    <x-slot name="title">Edit Mahasiswa</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <a href="{{ route('mahasiswa.index') }}" class="hover:text-navy-700">Data Mahasiswa</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Edit</span>
    </x-slot>
    <x-slot name="header">Edit Data Mahasiswa</x-slot>

    <div class="max-w-2xl">
        <div class="sim-card p-6 sm:p-8">
            <div class="mb-6 pb-4 border-b border-beige-200">
                <h2 class="text-lg font-bold text-navy-800">Perbarui Data: {{ $mahasiswa->nama }}</h2>
                <p class="text-xs text-navy-400 mt-0.5">NIM: {{ $mahasiswa->nim }}</p>
            </div>

            <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="nim" value="NIM" />
                        <x-text-input id="nim" name="nim" type="text" :value="old('nim', $mahasiswa->nim)" required />
                        <x-input-error :messages="$errors->get('nim')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="angkatan" value="Angkatan" />
                        <x-text-input id="angkatan" name="angkatan" type="text" :value="old('angkatan', $mahasiswa->angkatan)" required />
                        <x-input-error :messages="$errors->get('angkatan')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <x-input-label for="nama" value="Nama Lengkap" />
                    <x-text-input id="nama" name="nama" type="text" :value="old('nama', $mahasiswa->nama)" required />
                    <x-input-error :messages="$errors->get('nama')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <x-input-label for="prodi_id" value="Program Studi" />
                        <select id="prodi_id" name="prodi_id" class="sim-input" required>
                            <option value="">Pilih Program Studi</option>
                            @foreach ($prodis as $prodi)
                                <option value="{{ $prodi->id }}" @selected((string) old('prodi_id', $mahasiswa->prodi_id) === (string) $prodi->id)>
                                    {{ $prodi->kode }} — {{ $prodi->nama }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('prodi_id')" class="mt-1.5" />
                    </div>

                    <div>
                        <x-input-label for="email" value="Email" />
                        <x-text-input id="email" name="email" type="email" :value="old('email', $mahasiswa->email)" required />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <x-input-label for="alamat" value="Alamat Lengkap" />
                    <textarea id="alamat" name="alamat" rows="3" class="sim-input" required>{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                    <x-input-error :messages="$errors->get('alamat')" class="mt-1.5" />
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-beige-200">
                    <a href="{{ route('mahasiswa.index') }}" class="sim-btn-secondary">
                        <x-icon name="arrow-left" class="w-4 h-4" />
                        <span>Batal</span>
                    </a>
                    <button type="submit" class="sim-btn-primary">
                        <x-icon name="check" class="w-4 h-4" />
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
