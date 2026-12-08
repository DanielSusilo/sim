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
    <body class="font-sans text-navy-700 antialiased bg-offwhite">
        <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 sm:py-12">
            <!-- Brand Header -->
            <a href="/" class="flex items-center gap-3 mb-6 group">
                <x-application-logo class="w-12 h-12 transition-transform duration-200 group-hover:scale-105" />
                <div>
                    <span class="block text-xl font-extrabold tracking-tight text-navy-800 leading-none">SIM Akademik</span>
                    <span class="block text-xs font-semibold uppercase tracking-widest text-gold-600 mt-1">Sistem Informasi Mahasiswa</span>
                </div>
            </a>

            <!-- Auth Card -->
            <div class="w-full sm:max-w-md bg-white rounded-3xl border border-beige-200 shadow-card p-6 sm:p-8">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-navy-400 text-center">
                &copy; {{ date('Y') }} Sistem Informasi Mahasiswa • Modern Classic Academic
            </p>
        </div>
    </body>
</html>
