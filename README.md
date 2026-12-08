# Sistem Informasi Mahasiswa (SIM)

Aplikasi web **Sistem Informasi Mahasiswa (SIM)** berbasis **Laravel 12** dengan konsep desain **Modern Classic Academic – Gen Z Edition**. Aplikasi ini dirancang untuk memudahkan pengelolaan data mahasiswa, program studi, pengguna, serta menyajikan statistik akademik secara dinamis melalui dashboard yang responsif.

## Teknologi yang Digunakan

- **Backend:** Laravel 12 (PHP 8.2+)
- **Database:** MySQL / SQLite (konfigurasi melalui `.env`)
- **Frontend:** Blade Template, Alpine.js
- **Styling:** Tailwind CSS (Palet: Midnight Navy `#17263F`, Warm Beige `#E9E1D2`, Classic Gold `#B99A62`, Off White `#F7F7F4`, Forest Green `#263C35`)
- **Tipografi & Ikon:** Plus Jakarta Sans, Inter, Lucide Icons
- **Build Tool:** Vite
- **Autentikasi:** Laravel Breeze + Role-based Access Control (`admin`, `operator`, `mahasiswa`)
- **Version Control:** Git dan GitHub

## Daftar Fitur

1. **Autentikasi & Otorisasi Berbasis Role**
   - Login, registrasi publik (otomatis sebagai role `mahasiswa`), lupa kata sandi, dan logout.
   - Tombol tampil/sembunyikan kata sandi pada halaman login dan registrasi.
   - Penolakan login untuk akun yang dinonaktifkan (`is_active = false`).
   - Proteksi seluruh halaman internal menggunakan middleware `auth`, `active`, dan `role`.
2. **Dashboard Akademik Dinamis**
   - Kartu statistik real-time dari database: Total Mahasiswa, Program Studi, Total Pengguna, dan Jumlah Angkatan.
   - Visualisasi grafik jumlah mahasiswa per angkatan, distribusi per program studi, dan akumulasi pertumbuhan mahasiswa.
   - Aktivitas terbaru (`ActivityLog`), notifikasi navbar, informasi sistem, profil pengguna aktif, dan jam sistem live.
   - Empty state informatif ketika database masih kosong.
3. **Manajemen Data Mahasiswa (CRUD)**
   - Tambah, lihat detail (`show`), edit, dan hapus mahasiswa dengan modal konfirmasi.
   - Pencarian berdasarkan NIM, nama, atau email serta filter Program Studi dan Angkatan.
   - Pagination dan validasi keunikan NIM serta email pada tabel `mahasiswas`.
   - Role `mahasiswa` hanya dapat melihat data akademik miliknya sendiri.
4. **Manajemen Program Studi (CRUD)**
   - Tambah, edit, hapus, dan pencarian Program Studi (`kode`, `nama`) oleh `admin` dan `operator`.
   - Relasi `Prodi` (`hasMany`) dan `Mahasiswa` (`belongsTo` via `prodi_id`).
5. **Manajemen Pengguna & Profil**
   - Halaman khusus `admin` untuk melihat daftar pengguna, mengubah role, mengaktifkan/menonaktifkan akun, dan mereset kata sandi.
   - Halaman **Profil Saya** dan **Pengaturan** untuk seluruh pengguna yang login.
6. **Responsive Design**
   - Sidebar desktop yang berubah menjadi drawer pada perangkat mobile, tabel responsif dengan tampilan kartu di mobile, dan tata letak bebas horizontal overflow.

## Persyaratan Instalasi

Pastikan perangkat Anda telah terpasang:
- PHP `^8.2` (ekstensi `pdo_mysql` / `pdo_sqlite`, `mbstring`, `openssl`, `fileinfo`)
- Composer
- Node.js & NPM
- MySQL (atau SQLite untuk pengembangan lokal)
- Git

## Cara Instalasi & Konfigurasi Database

1. **Clone repository:**
   ```bash
   git clone https://github.com/DanielSusilo/sim.git
   cd sim
   ```

2. **Instal dependensi PHP dan JavaScript:**
   ```bash
   composer install
   npm install
   ```

3. **Salin file konfigurasi lingkungan:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Konfigurasi database pada `.env`:**
   Untuk MySQL:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sim_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```

5. **Jalankan migrasi dan seeder awal:**
   ```bash
   php artisan migrate --seed
   ```

## Cara Menjalankan Aplikasi

Jalankan build frontend dan server pengembangan Laravel:
```bash
npm run build
php artisan serve
```
Atau jalankan dalam mode pengembangan bersamaan (`vite` + `artisan serve`):
```bash
composer run dev
```
Buka browser pada `http://127.0.0.1:8000`.

## Struktur Folder Utama

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/                 # Controller autentikasi Laravel Breeze
│   │   ├── DashboardController.php
│   │   ├── MahasiswaController.php
│   │   ├── ProdiController.php
│   │   ├── ProfileController.php
│   │   └── UserController.php
│   └── Middleware/
│       ├── EnsureUserIsActive.php
│       └── RoleMiddleware.php
└── Models/
    ├── ActivityLog.php
    ├── Mahasiswa.php
    ├── Prodi.php
    └── User.php
database/
├── migrations/                   # Skema tabel & relasi prodi_id, user_id, role
└── seeders/                      # DatabaseSeeder (prodi & akun default)
resources/
├── css/app.css                   # Design tokens Modern Classic Academic
└── views/
    ├── auth/                     # Login, registrasi, reset password
    ├── components/               # Icon Lucide, logo, modal konfirmasi, flash alert
    ├── layouts/                  # App sidebar+navbar layout & guest layout
    ├── mahasiswa/                # index, create, edit, show
    ├── prodi/                    # index, create, edit
    ├── profile/                  # Profil pengguna
    ├── settings/                 # Pengaturan akun
    └── users/                    # Manajemen pengguna (admin)
tests/
└── Feature/                      # Pengujian autentikasi, role, CRUD mahasiswa, prodi, user
```

## Informasi Autentikasi dan Role

Terdapat 3 role pada sistem:
- **`admin`**: Akses penuh ke Dashboard, Data Mahasiswa, Program Studi, Manajemen Pengguna, Profil, dan Pengaturan.
- **`operator`**: Akses ke Dashboard, Data Mahasiswa, Program Studi, Profil, dan Pengaturan.
- **`mahasiswa`**: Akses ke Dashboard, informasi akademik miliknya sendiri, Profil, dan Pengaturan.

Registrasi publik (`/register`) **selalu** membuat akun dengan role `mahasiswa`.

Akun bawaan hasil `php artisan db:seed`:
- **Admin:** `admin@sim.ac.id` / `password`
- **Operator:** `operator@sim.ac.id` / `password`
- **Mahasiswa:** `mahasiswa@sim.ac.id` / `password`

## Cara Menjalankan Pengujian

```bash
php artisan test
# atau langsung melalui PHPUnit:
php vendor/phpunit/phpunit/phpunit
```
Pastikan build aset dan daftar route juga terverifikasi:
```bash
npm run build
php artisan route:list
```

## Panduan Git

- Branch utama: `main` (selalu dijaga dalam kondisi stabil).
- Pengembangan fitur dilakukan pada branch terpisah (`fitur/*`, `fix/*`, `docs/*`).
- Gunakan format **Conventional Commits** (`feat:`, `fix:`, `style:`, `test:`, `docs:`, `refactor:`).
- File `.env`, `vendor/`, `node_modules/`, dan `public/build/` diabaikan oleh `.gitignore` dan tidak boleh di-commit.
