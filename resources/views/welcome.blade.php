<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Sistem Informasi Mahasiswa (SIM) — Modern Classic Academic</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-offwhite text-navy-700">
        <!-- Top Navbar -->
        <header class="border-b border-beige-200 bg-white/80 backdrop-blur-md sticky top-0 z-30">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                <a href="/" class="flex items-center gap-3">
                    <x-application-logo class="w-9 h-9" />
                    <div>
                        <span class="block text-base font-extrabold text-navy-800 leading-none">SIM Akademik</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-widest text-gold-600 mt-0.5">Gen Z Edition</span>
                    </div>
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="sim-btn-primary">
                            <x-icon name="layout-dashboard" class="w-4 h-4" />
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="sim-btn-secondary">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="sim-btn-primary">
                                Daftar Mahasiswa
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-20">
            <div class="grid lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-beige-100 border border-beige-300 text-xs font-bold uppercase tracking-wider text-navy-700">
                        <span class="w-2 h-2 rounded-full bg-gold-400"></span>
                        Modern Classic Academic
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold text-navy-800 tracking-tight leading-tight">
                        Kelola Data Akademik Mahasiswa Lebih <span class="text-gold-600">Cepat, Rapi,</span> dan Terintegrasi.
                    </h1>
                    <p class="text-base sm:text-lg text-navy-500 leading-relaxed max-w-2xl">
                        Sistem Informasi Mahasiswa (SIM) dirancang dengan pengalaman pengguna yang intuitif bagi mahasiswa, operator, dan administrator akademik.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="sim-btn-primary px-6 py-3">
                                <span>Masuk ke Dashboard</span>
                                <x-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="sim-btn-primary px-6 py-3">
                                <span>Masuk ke Portal SIM</span>
                                <x-icon name="arrow-right" class="w-4 h-4" />
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="sim-btn-secondary px-6 py-3">
                                    Registrasi Akun Mahasiswa
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Feature Preview Card -->
                <div class="lg:col-span-5">
                    <div class="sim-card p-6 sm:p-8 bg-navy-700 text-white border-navy-800 space-y-5">
                        <div class="flex items-center justify-between border-b border-navy-600 pb-4">
                            <div>
                                <p class="text-xs uppercase tracking-widest text-gold-300 font-semibold">Fitur Utama</p>
                                <h2 class="text-lg font-bold mt-0.5">Portal Akademik Terpadu</h2>
                            </div>
                            <div class="w-10 h-10 rounded-xl bg-gold-400/20 text-gold-300 flex items-center justify-center">
                                <x-icon name="graduation-cap" class="w-5 h-5" />
                            </div>
                        </div>
                        <ul class="space-y-3.5 text-sm text-navy-100">
                            <li class="flex items-start gap-3">
                                <x-icon name="check-circle" class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" />
                                <span>Statistik mahasiswa &amp; sebaran program studi real-time.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-icon name="check-circle" class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" />
                                <span>Manajemen data mahasiswa &amp; program studi terstruktur.</span>
                            </li>
                            <li class="flex items-start gap-3">
                                <x-icon name="check-circle" class="w-5 h-5 text-gold-400 shrink-0 mt-0.5" />
                                <span>Kontrol akses berbasis role (Admin, Operator, Mahasiswa).</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>
