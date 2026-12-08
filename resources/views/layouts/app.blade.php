@php
    $recentNotifications = \App\Models\ActivityLog::with('user')
        ->latest()
        ->take(5)
        ->get();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? config('app.name', 'SIM Akademik') }} — Sistem Informasi Mahasiswa</title>

        <!-- Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>[x-cloak] { display: none !important; }</style>
    </head>
    <body class="font-sans antialiased bg-offwhite text-navy-700 overflow-x-hidden">
        <div x-data="{ sidebarOpen: false }" class="min-h-screen flex bg-offwhite overflow-x-hidden">
            @include('layouts.sidebar')

            <!-- Main Content Area -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Top Navbar -->
                <header class="sticky top-0 z-30 h-16 bg-white/90 backdrop-blur-md border-b border-beige-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3 min-w-0">
                        <!-- Mobile Hamburger -->
                        <button
                            type="button"
                            @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-xl text-navy-700 hover:bg-beige-100 focus:outline-none focus:ring-2 focus:ring-gold-400"
                            aria-label="Buka menu"
                        >
                            <x-icon name="menu" class="w-5 h-5" />
                        </button>

                        <!-- Breadcrumb / Page Title -->
                        <div class="min-w-0">
                            @isset($breadcrumb)
                                <nav class="flex items-center gap-1.5 text-xs text-navy-400 mb-0.5" aria-label="Breadcrumb">
                                    {{ $breadcrumb }}
                                </nav>
                            @endisset
                            @isset($header)
                                <div class="text-base sm:text-lg font-bold text-navy-800 truncate">
                                    {{ $header }}
                                </div>
                            @else
                                <div class="text-base sm:text-lg font-bold text-navy-800 truncate">
                                    Sistem Informasi Mahasiswa
                                </div>
                            @endisset
                        </div>
                    </div>

                    <!-- Right Actions -->
                    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                        <!-- Date pill (desktop) -->
                        <div class="hidden md:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-beige-100/80 border border-beige-200 text-xs font-medium text-navy-600">
                            <x-icon name="calendar" class="w-3.5 h-3.5 text-gold-500" />
                            <span>{{ now()->translatedFormat('d M Y') }}</span>
                        </div>

                        <!-- Notifications Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                class="relative p-2 rounded-xl bg-offwhite hover:bg-beige-100 text-navy-600 border border-beige-200 transition-colors"
                                aria-label="Notifikasi"
                            >
                                <x-icon name="bell" class="w-5 h-5" />
                                @if ($recentNotifications->isNotEmpty())
                                    <span class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-gold-400 ring-2 ring-white"></span>
                                @endif
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                @click.outside="open = false"
                                x-transition
                                class="absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-beige-200 shadow-card overflow-hidden z-50"
                            >
                                <div class="px-4 py-3 bg-navy-700 text-white flex items-center justify-between">
                                    <span class="text-xs font-bold uppercase tracking-wider">Notifikasi Terbaru</span>
                                    <span class="text-[11px] text-gold-300">{{ $recentNotifications->count() }} aktivitas</span>
                                </div>
                                <div class="divide-y divide-beige-100 max-h-72 overflow-y-auto">
                                    @forelse ($recentNotifications as $notif)
                                        <div class="px-4 py-3 hover:bg-offwhite/70 transition-colors">
                                            <p class="text-xs font-semibold text-navy-800">{{ $notif->description }}</p>
                                            <p class="text-[11px] text-navy-400 mt-1">
                                                {{ $notif->user?->name ?? 'Sistem' }} • {{ $notif->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    @empty
                                        <div class="px-4 py-6 text-center text-xs text-navy-400">
                                            Belum ada aktivitas terbaru.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        <!-- User Profile Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button
                                type="button"
                                @click="open = !open"
                                class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl bg-offwhite hover:bg-beige-100 border border-beige-200 transition-colors"
                            >
                                <div class="w-7 h-7 rounded-lg bg-navy-700 text-gold-300 flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-xs font-bold text-navy-800 leading-tight max-w-[120px] truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[10px] font-semibold uppercase tracking-wider text-gold-600">{{ Auth::user()->role }}</p>
                                </div>
                                <x-icon name="chevron-down" class="w-4 h-4 text-navy-400" />
                            </button>

                            <div
                                x-show="open"
                                x-cloak
                                @click.outside="open = false"
                                x-transition
                                class="absolute right-0 mt-2 w-52 bg-white rounded-2xl border border-beige-200 shadow-card py-1.5 z-50"
                            >
                                <div class="px-4 py-2 border-b border-beige-100">
                                    <p class="text-xs font-bold text-navy-800 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] text-navy-400 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-navy-700 hover:bg-beige-50">
                                    <x-icon name="user" class="w-4 h-4 text-navy-400" />
                                    Profil Saya
                                </a>
                                @if (Route::has('settings.index'))
                                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2.5 px-4 py-2 text-xs font-medium text-navy-700 hover:bg-beige-50">
                                        <x-icon name="settings" class="w-4 h-4 text-navy-400" />
                                        Pengaturan
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}" class="border-t border-beige-100 mt-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-2.5 px-4 py-2 text-xs font-semibold text-red-600 hover:bg-red-50">
                                        <x-icon name="log-out" class="w-4 h-4" />
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                    <x-flash-alert />
                    {{ $slot }}
                </main>

                <!-- Footer -->
                <footer class="px-6 py-4 border-t border-beige-200/80 text-xs text-navy-400 flex flex-col sm:flex-row items-center justify-between gap-2">
                    <span>&copy; {{ date('Y') }} Sistem Informasi Mahasiswa (SIM) — Modern Classic Academic</span>
                    <span class="text-gold-600 font-medium">Laravel {{ app()->version() }}</span>
                </footer>
            </div>
        </div>
    </body>
</html>
