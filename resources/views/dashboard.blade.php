<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>
    <x-slot name="breadcrumb">
        <span>SIM</span>
        <x-icon name="chevron-right" class="w-3.5 h-3.5" />
        <span class="text-navy-700 font-semibold">Dashboard</span>
    </x-slot>
    <x-slot name="header">Dashboard Akademik</x-slot>

    <div class="space-y-6">
        <!-- Welcome & Live Clock Banner -->
        <div class="sim-card p-6 sm:p-7 bg-navy-700 text-white border-navy-800 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-gold-400/20 border border-gold-400/30 text-gold-300 text-xs font-semibold uppercase tracking-wider">
                        <x-icon name="shield" class="w-3.5 h-3.5" />
                        Role: {{ ucfirst($user->role) }}
                    </span>
                    <h2 class="mt-3 text-xl sm:text-2xl font-extrabold tracking-tight">
                        Selamat datang kembali, {{ $user->name }}
                    </h2>
                    <p class="mt-1 text-sm text-navy-200 max-w-2xl">
                        Pantau ringkasan data mahasiswa, distribusi program studi, dan aktivitas akademik secara real-time dari basis data.
                    </p>
                </div>

                <!-- Live Date & Time -->
                <div
                    x-data="{
                        time: '',
                        date: '',
                        update() {
                            const now = new Date();
                            this.time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                            this.date = now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                        }
                    }"
                    x-init="update(); setInterval(() => update(), 1000)"
                    class="rounded-2xl bg-navy-800/80 border border-navy-600/70 px-5 py-4 shrink-0"
                >
                    <div class="flex items-center gap-2 text-xs text-gold-300 font-semibold uppercase tracking-wider">
                        <x-icon name="clock" class="w-4 h-4" />
                        <span>Waktu Sistem</span>
                    </div>
                    <div class="mt-1.5 text-2xl font-extrabold tracking-tight tabular-nums" x-text="time">{{ now()->format('H:i:s') }}</div>
                    <div class="text-xs text-navy-200 mt-0.5" x-text="date">{{ now()->translatedFormat('l, d F Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Mahasiswa Personal Academic Card (for role mahasiswa) -->
        @if ($user->isMahasiswa())
            <div class="sim-card p-6 border-l-4 border-l-gold-400">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-gold-600">Informasi Akademik Saya</p>
                        @if ($myMahasiswa)
                            <h3 class="text-lg font-bold text-navy-800 mt-1">{{ $myMahasiswa->nama }} — {{ $myMahasiswa->nim }}</h3>
                            <p class="text-sm text-navy-500 mt-1">
                                Program Studi: <span class="font-semibold text-navy-700">{{ $myMahasiswa->nama_prodi }}</span>
                                • Angkatan <span class="font-semibold text-navy-700">{{ $myMahasiswa->angkatan ?? '-' }}</span>
                            </p>
                        @else
                            <h3 class="text-base font-bold text-navy-800 mt-1">Data Mahasiswa Belum Terhubung</h3>
                            <p class="text-sm text-navy-500 mt-1">Akun Anda belum ditautkan dengan profil mahasiswa. Hubungi operator akademik jika diperlukan.</p>
                        @endif
                    </div>
                    @if ($myMahasiswa)
                        <a href="{{ route('mahasiswa.show', $myMahasiswa->id) }}" class="sim-btn-secondary shrink-0">
                            Lihat Detail Akademik
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <!-- 4 Main Stat Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
            <div class="sim-card-hover p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-400">Total Mahasiswa</span>
                    <div class="w-10 h-10 rounded-xl bg-navy-50 text-navy-700 flex items-center justify-center">
                        <x-icon name="graduation-cap" class="w-5 h-5" />
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-navy-800 tabular-nums">{{ number_format($totalMahasiswa) }}</p>
                <p class="mt-1 text-xs text-navy-400">Terdaftar dalam database</p>
            </div>

            <div class="sim-card-hover p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-400">Program Studi</span>
                    <div class="w-10 h-10 rounded-xl bg-gold-50 text-gold-600 flex items-center justify-center">
                        <x-icon name="book-open" class="w-5 h-5" />
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-navy-800 tabular-nums">{{ number_format($totalProdi) }}</p>
                <p class="mt-1 text-xs text-navy-400">Program studi aktif</p>
            </div>

            <div class="sim-card-hover p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-400">Total Pengguna</span>
                    <div class="w-10 h-10 rounded-xl bg-forest-50 text-forest-600 flex items-center justify-center">
                        <x-icon name="users" class="w-5 h-5" />
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-navy-800 tabular-nums">{{ number_format($totalUsers) }}</p>
                <p class="mt-1 text-xs text-navy-400">Akun terdaftar di portal</p>
            </div>

            <div class="sim-card-hover p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-navy-400">Jumlah Angkatan</span>
                    <div class="w-10 h-10 rounded-xl bg-beige-100 text-navy-700 flex items-center justify-center">
                        <x-icon name="calendar" class="w-5 h-5" />
                    </div>
                </div>
                <p class="mt-3 text-3xl font-extrabold text-navy-800 tabular-nums">{{ number_format($totalAngkatan) }}</p>
                <p class="mt-1 text-xs text-navy-400">Kelompok tahun masuk</p>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Chart 1: Mahasiswa Berdasarkan Angkatan -->
            <div class="lg:col-span-7 sim-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-navy-800">Mahasiswa Berdasarkan Angkatan</h3>
                        <p class="text-xs text-navy-400 mt-0.5">Jumlah mahasiswa per tahun masuk</p>
                    </div>
                    <span class="sim-badge bg-navy-50 text-navy-700">Bar Chart</span>
                </div>

                @if ($angkatanStats->isEmpty())
                    <div class="py-12 text-center border border-dashed border-beige-300 rounded-2xl bg-offwhite/60">
                        <x-icon name="graduation-cap" class="w-8 h-8 text-navy-300 mx-auto" />
                        <p class="mt-2 text-sm font-semibold text-navy-600">Belum ada data mahasiswa</p>
                        <p class="text-xs text-navy-400 mt-1">Tambahkan data mahasiswa untuk melihat grafik angkatan.</p>
                        @if ($user->isStaff())
                            <a href="{{ route('mahasiswa.create') }}" class="sim-btn-primary mt-4">
                                <x-icon name="plus" class="w-4 h-4" />
                                Tambah Mahasiswa
                            </a>
                        @endif
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($angkatanStats as $row)
                            @php $pct = round(($row->total / $maxAngkatanCount) * 100); @endphp
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1.5">
                                    <span class="text-navy-700">Angkatan {{ $row->angkatan }}</span>
                                    <span class="text-navy-500 tabular-nums">{{ $row->total }} mahasiswa</span>
                                </div>
                                <div class="w-full h-3.5 rounded-full bg-beige-100 overflow-hidden">
                                    <div
                                        class="h-full rounded-full bg-navy-700 transition-all duration-500"
                                        style="width: {{ max(6, $pct) }}%"
                                    ></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Chart 2: Distribusi Program Studi -->
            <div class="lg:col-span-5 sim-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-navy-800">Distribusi Program Studi</h3>
                        <p class="text-xs text-navy-400 mt-0.5">Sebaran mahasiswa tiap prodi</p>
                    </div>
                    <span class="sim-badge bg-gold-50 text-gold-600">Prodi</span>
                </div>

                @if ($prodiStats->isEmpty())
                    <div class="py-12 text-center border border-dashed border-beige-300 rounded-2xl bg-offwhite/60">
                        <x-icon name="book-open" class="w-8 h-8 text-navy-300 mx-auto" />
                        <p class="mt-2 text-sm font-semibold text-navy-600">Belum ada data program studi</p>
                        <p class="text-xs text-navy-400 mt-1">Tambahkan program studi untuk melihat distribusi.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($prodiStats as $prodi)
                            @php
                                $prodiPct = $totalMahasiswa > 0 ? round(($prodi->mahasiswas_count / $totalMahasiswa) * 100) : 0;
                            @endphp
                            <div class="p-3.5 rounded-xl bg-offwhite/80 border border-beige-200/70">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="text-xs font-bold text-gold-600">{{ $prodi->kode }}</span>
                                        <p class="text-sm font-semibold text-navy-800 truncate">{{ $prodi->nama }}</p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <span class="text-sm font-extrabold text-navy-800 tabular-nums">{{ $prodi->mahasiswas_count }}</span>
                                        <span class="block text-[11px] text-navy-400">{{ $prodiPct }}%</span>
                                    </div>
                                </div>
                                <div class="mt-2.5 w-full h-2 rounded-full bg-beige-200 overflow-hidden">
                                    <div class="h-full rounded-full bg-gold-400" style="width: {{ $prodiPct }}%"></div>
                                </div>
                            </div>
                        @endforeach

                        @if ($unlinkedCount > 0)
                            <p class="text-xs text-navy-400">
                                * {{ $unlinkedCount }} mahasiswa belum ditautkan ke program studi resmi.
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <!-- Growth Chart & Additional Info Row -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <!-- Chart 3: Statistik Pertumbuhan Mahasiswa -->
            <div class="lg:col-span-5 sim-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-navy-800">Pertumbuhan Jumlah Mahasiswa</h3>
                        <p class="text-xs text-navy-400 mt-0.5">Akumulasi pertumbuhan per angkatan</p>
                    </div>
                    <div class="w-9 h-9 rounded-xl bg-forest-50 text-forest-600 flex items-center justify-center">
                        <x-icon name="trending-up" class="w-5 h-5" />
                    </div>
                </div>

                @if ($growthStats->isEmpty())
                    <div class="py-10 text-center border border-dashed border-beige-300 rounded-2xl bg-offwhite/60">
                        <p class="text-sm font-medium text-navy-500">Belum ada tren pertumbuhan.</p>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach ($growthStats as $point)
                            @php $cumPct = round(($point['cumulative'] / $maxGrowthCount) * 100); @endphp
                            <div class="flex items-center gap-3">
                                <span class="w-12 text-xs font-bold text-navy-700 tabular-nums">{{ $point['label'] }}</span>
                                <div class="flex-1 h-7 rounded-xl bg-beige-100 overflow-hidden relative flex items-center">
                                    <div
                                        class="h-full bg-forest-600 rounded-xl transition-all duration-500 flex items-center justify-end pr-2.5"
                                        style="width: {{ max(14, $cumPct) }}%"
                                    >
                                        <span class="text-[11px] font-bold text-white tabular-nums">{{ $point['cumulative'] }}</span>
                                    </div>
                                </div>
                                <span class="w-14 text-right text-xs font-semibold text-forest-600 tabular-nums">+{{ $point['added'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Aktivitas Terbaru -->
            <div class="lg:col-span-4 sim-card p-6">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-base font-bold text-navy-800">Aktivitas Terbaru</h3>
                        <p class="text-xs text-navy-400 mt-0.5">Log perubahan sistem</p>
                    </div>
                    <x-icon name="activity" class="w-5 h-5 text-gold-500" />
                </div>

                @if ($recentActivities->isEmpty())
                    <div class="py-10 text-center border border-dashed border-beige-300 rounded-2xl bg-offwhite/60">
                        <p class="text-sm font-medium text-navy-500">Belum ada aktivitas tercatat.</p>
                    </div>
                @else
                    <div class="space-y-3.5">
                        @foreach ($recentActivities as $activity)
                            <div class="flex items-start gap-3 pb-3 border-b border-beige-100 last:border-0 last:pb-0">
                                <span class="w-2 h-2 rounded-full bg-gold-400 mt-1.5 shrink-0"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-semibold text-navy-800 leading-snug">{{ $activity->description }}</p>
                                    <p class="text-[11px] text-navy-400 mt-0.5">
                                        {{ $activity->user?->name ?? 'Sistem' }} • {{ $activity->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Profil & Informasi Sistem -->
            <div class="lg:col-span-3 space-y-6">
                <div class="sim-card p-5">
                    <h3 class="text-sm font-bold text-navy-800 mb-3">Profil Pengguna</h3>
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-xl bg-navy-700 text-gold-300 flex items-center justify-center font-bold text-sm shrink-0">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-navy-800 truncate">{{ $user->name }}</p>
                            <p class="text-xs text-navy-400 truncate">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="mt-4 pt-3 border-t border-beige-100 flex items-center justify-between text-xs">
                        <span class="text-navy-400">Status Akun</span>
                        <span class="sim-badge bg-forest-50 text-forest-700">Aktif</span>
                    </div>
                </div>

                <div class="sim-card p-5">
                    <h3 class="text-sm font-bold text-navy-800 mb-3">Informasi Sistem</h3>
                    <dl class="space-y-2 text-xs">
                        <div class="flex justify-between">
                            <dt class="text-navy-400">Framework</dt>
                            <dd class="font-semibold text-navy-800">Laravel {{ $systemInfo['laravel'] }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-navy-400">PHP</dt>
                            <dd class="font-semibold text-navy-800">{{ $systemInfo['php'] }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-navy-400">Database</dt>
                            <dd class="font-semibold text-navy-800 uppercase">{{ $systemInfo['database'] }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-navy-400">Environment</dt>
                            <dd class="font-semibold text-navy-800 uppercase">{{ $systemInfo['environment'] }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
