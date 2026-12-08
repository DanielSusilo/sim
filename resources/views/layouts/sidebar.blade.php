@php
    $user = auth()->user();
    $navItems = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'active' => request()->routeIs('dashboard'),
            'icon' => 'layout-dashboard',
            'show' => true,
        ],
        [
            'label' => 'Data Mahasiswa',
            'route' => 'mahasiswa.index',
            'active' => request()->routeIs('mahasiswa.*'),
            'icon' => 'graduation-cap',
            'show' => Route::has('mahasiswa.index'),
        ],
        [
            'label' => 'Program Studi',
            'route' => 'prodi.index',
            'active' => request()->routeIs('prodi.*'),
            'icon' => 'book-open',
            'show' => Route::has('prodi.index') && $user->isStaff(),
        ],
        [
            'label' => 'Manajemen Pengguna',
            'route' => 'users.index',
            'active' => request()->routeIs('users.*'),
            'icon' => 'users',
            'show' => Route::has('users.index') && $user->isAdmin(),
        ],
        [
            'label' => 'Profil Saya',
            'route' => 'profile.edit',
            'active' => request()->routeIs('profile.*'),
            'icon' => 'user',
            'show' => Route::has('profile.edit'),
        ],
        [
            'label' => 'Pengaturan',
            'route' => 'settings.index',
            'active' => request()->routeIs('settings.*'),
            'icon' => 'settings',
            'show' => Route::has('settings.index'),
        ],
    ];
@endphp

<!-- Mobile Sidebar Backdrop -->
<div
    x-show="sidebarOpen"
    x-cloak
    @click="sidebarOpen = false"
    class="fixed inset-0 z-40 bg-navy-900/60 backdrop-blur-sm lg:hidden"
    x-transition:enter="transition-opacity ease-linear duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
></div>

<!-- Sidebar -->
<aside
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-navy-700 text-white flex flex-col transition-transform duration-200 ease-in-out lg:static lg:inset-auto lg:shrink-0 border-r border-navy-800"
>
    <!-- Brand -->
    <div class="flex items-center justify-between h-16 px-6 border-b border-navy-600/70">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
            <x-application-logo class="w-9 h-9 shrink-0 transition-transform duration-200 group-hover:scale-105" />
            <div>
                <span class="block text-base font-bold tracking-tight text-white leading-none">SIM Akademik</span>
                <span class="block text-[11px] font-medium text-gold-300 tracking-widest uppercase mt-1">Modern Classic</span>
            </div>
        </a>
        <button
            type="button"
            @click="sidebarOpen = false"
            class="lg:hidden p-1.5 rounded-lg text-navy-200 hover:text-white hover:bg-navy-600"
            aria-label="Tutup menu"
        >
            <x-icon name="x" class="w-5 h-5" />
        </button>
    </div>

    <!-- User Summary Card -->
    <div class="px-4 py-4 border-b border-navy-600/50">
        <div class="flex items-center gap-3 rounded-2xl bg-navy-800/70 p-3 border border-navy-600/60">
            <div class="w-10 h-10 rounded-xl bg-gold-400/20 border border-gold-400/40 text-gold-300 flex items-center justify-center font-bold text-sm shrink-0">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-semibold text-white truncate">{{ $user->name }}</p>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold uppercase tracking-wider text-gold-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    {{ ucfirst($user->role) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation Links -->
    <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">
        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-widest text-navy-300">Menu Utama</p>
        @foreach ($navItems as $item)
            @if ($item['show'])
                <a
                    href="{{ route($item['route']) }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all duration-150 {{ $item['active'] ? 'bg-gold-400 text-navy-900 font-semibold shadow-sm' : 'text-navy-100 hover:bg-navy-600/70 hover:text-white' }}"
                >
                    <x-icon :name="$item['icon']" class="w-5 h-5 shrink-0" />
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @endif
        @endforeach
    </nav>

    <!-- Logout Footer -->
    <div class="p-4 border-t border-navy-600/70">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-beige-200 hover:bg-red-500/20 hover:text-red-200 transition-all duration-150"
            >
                <x-icon name="log-out" class="w-5 h-5 shrink-0" />
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
