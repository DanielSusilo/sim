<x-app-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>
    <x-slot name="breadcrumb">
        <a href="{{ route('dashboard') }}" class="hover:text-navy-700">Dashboard</a>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Manajemen Pengguna</span>
    </x-slot>
    <x-slot name="header">Manajemen Pengguna</x-slot>

    <div class="space-y-6">
        <div>
            <h2 class="text-lg font-bold text-navy-800">Daftar Akun Pengguna</h2>
            <p class="text-xs text-navy-400 mt-0.5">Kelola hak akses role, status aktif akun, dan informasi pengguna.</p>
        </div>

        <!-- Search & Role Filter -->
        <form method="GET" action="{{ route('users.index') }}" class="sim-card p-4">
            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                <div class="sm:col-span-6">
                    <label for="q" class="sim-label">Cari Pengguna</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-navy-400">
                            <x-icon name="search" class="w-4 h-4" />
                        </span>
                        <input
                            type="text"
                            id="q"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama atau email..."
                            class="sim-input pl-9"
                        >
                    </div>
                </div>
                <div class="sm:col-span-4">
                    <label for="role" class="sim-label">Role</label>
                    <select id="role" name="role" class="sim-input">
                        <option value="">Semua Role</option>
                        @foreach (\App\Models\User::ROLES as $r)
                            <option value="{{ $r }}" @selected($role === $r)>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="sim-btn-primary w-full">Filter</button>
                    @if ($search !== '' || $role !== '')
                        <a href="{{ route('users.index') }}" class="sim-btn-secondary px-3" title="Reset">
                            <x-icon name="x" class="w-4 h-4" />
                        </a>
                    @endif
                </div>
            </div>
        </form>

        <div class="sim-card overflow-hidden">
            @if ($users->isEmpty())
                <div class="p-12 text-center">
                    <p class="text-sm font-semibold text-navy-600">Tidak ada pengguna ditemukan.</p>
                </div>
            @else
                <div class="hidden md:block overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-navy-700 text-white text-xs uppercase tracking-wider">
                                <th class="px-5 py-3.5 font-semibold">No</th>
                                <th class="px-5 py-3.5 font-semibold">Nama</th>
                                <th class="px-5 py-3.5 font-semibold">Email</th>
                                <th class="px-5 py-3.5 font-semibold">Role</th>
                                <th class="px-5 py-3.5 font-semibold">Status</th>
                                <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-beige-200/70 text-sm">
                            @foreach ($users as $index => $u)
                                @php
                                    $roleClass = match($u->role) {
                                        'admin' => 'bg-navy-700 text-gold-300',
                                        'operator' => 'bg-gold-100 text-gold-600',
                                        default => 'bg-beige-100 text-navy-700',
                                    };
                                @endphp
                                <tr class="hover:bg-offwhite/80 transition-colors">
                                    <td class="px-5 py-3.5 text-navy-400 tabular-nums">{{ $users->firstItem() + $index }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-navy-800">
                                        {{ $u->name }}
                                        @if ($u->id === auth()->id())
                                            <span class="ml-1.5 text-[11px] font-bold text-gold-600">(Anda)</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-navy-500">{{ $u->email }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="sim-badge {{ $roleClass }}">{{ ucfirst($u->role) }}</span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if ($u->is_active)
                                            <span class="sim-badge bg-forest-50 text-forest-700">Aktif</span>
                                        @else
                                            <span class="sim-badge bg-red-50 text-red-700">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-2">
                                            <a href="{{ route('users.edit', $u->id) }}" class="sim-btn-secondary py-1.5 px-3 text-xs">
                                                Edit
                                            </a>
                                            @if ($u->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.toggle-active', $u->id) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="py-1.5 px-3 rounded-xl text-xs font-semibold transition-colors {{ $u->is_active ? 'bg-red-50 text-red-700 hover:bg-red-100' : 'bg-forest-50 text-forest-700 hover:bg-forest-100' }}">
                                                        {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Mobile Cards -->
                <div class="md:hidden divide-y divide-beige-200">
                    @foreach ($users as $u)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <p class="text-sm font-bold text-navy-800">{{ $u->name }}</p>
                                    <p class="text-xs text-navy-400">{{ $u->email }}</p>
                                </div>
                                <span class="sim-badge {{ $u->is_active ? 'bg-forest-50 text-forest-700' : 'bg-red-50 text-red-700' }}">
                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-beige-100">
                                <span class="sim-badge bg-beige-100 text-navy-700">{{ ucfirst($u->role) }}</span>
                                <div class="flex gap-2">
                                    <a href="{{ route('users.edit', $u->id) }}" class="sim-btn-secondary py-1.5 px-3 text-xs">Edit</a>
                                    @if ($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('users.toggle-active', $u->id) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="py-1.5 px-3 rounded-xl text-xs font-semibold {{ $u->is_active ? 'bg-red-50 text-red-700' : 'bg-forest-50 text-forest-700' }}">
                                                {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if ($users->hasPages())
                    <div class="px-5 py-4 border-t border-beige-200 bg-offwhite/50">
                        {{ $users->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
