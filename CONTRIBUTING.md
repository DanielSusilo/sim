# CONTRIBUTING – Panduan Kontribusi SIM

## 1. Tujuan

Dokumen ini menjadi panduan bagi anggota tim dalam mengembangkan **Sistem Informasi Mahasiswa (SIM)** berbasis Laravel 12 menggunakan Git dan GitHub.

## 2. Alur Kerja

1. Mengambil perubahan terbaru dari branch `main` menggunakan `git pull origin main`.
2. Membuat branch baru sesuai fitur/perbaikan yang dikerjakan.
3. Melakukan pengembangan dan pengujian kode (`php artisan test` / `php vendor/phpunit/phpunit/phpunit` serta `npm run build`).
4. Menyimpan perubahan menggunakan commit dengan format Conventional Commits.
5. Melakukan sinkronisasi dengan `git pull --rebase origin main`.
6. Mengirim branch ke GitHub menggunakan `git push origin <nama-branch>`.
7. Membuat Pull Request untuk proses pemeriksaan sebelum digabungkan ke `main`.

## 3. Standar Penamaan Branch

- `fitur/nama-fitur` untuk pengembangan fitur baru (misal: `fitur/authentication`, `fitur/manajemen-prodi`).
- `fix/nama-perbaikan` untuk perbaikan kesalahan (misal: `fix/database-relationship`).
- `docs/nama-dokumentasi` untuk perubahan dokumentasi (misal: `docs/update-readme`).

## 4. Standar Commit

Pesan commit menggunakan konvensi **Conventional Commits**:

- `feat:` untuk penambahan fitur baru.
- `fix:` untuk perbaikan bug.
- `style:` untuk perubahan UI/UX, desain, atau format kode tanpa mengubah logika.
- `test:` untuk penambahan atau pembaruan pengujian.
- `docs:` untuk perubahan dokumentasi.
- `refactor:` untuk perbaikan struktur kode.
- `chore:` untuk pemeliharaan proyek.

## 5. Standar Penulisan Kode

- Menggunakan struktur dan konvensi penamaan Laravel secara konsisten.
- Menggunakan nama class, method, dan variabel yang jelas sesuai fungsinya.
- Melakukan validasi input pada seluruh proses penyimpanan dan pembaruan data.
- Memisahkan logika aplikasi ke dalam controller, request, middleware, dan model sesuai tanggung jawabnya.
- Memisahkan komponen Blade agar mudah dipelihara.
- Memastikan seluruh pengujian lulus sebelum digabungkan ke `main`.

## 6. Aturan Repository

- Tidak mengunggah file `.env`.
- Tidak mengunggah folder `vendor/` dan `node_modules/`.
- Tidak memasukkan informasi rahasia atau kredensial ke dalam repository.
- Setiap fitur dikembangkan pada branch terpisah.
- Branch `main` harus selalu dalam kondisi stabil.
- Jangan menggunakan `git reset --hard`, `git clean -fd`, atau `git push --force` secara sembarangan.

## 7. Pull Request dan Code Review

Setiap perubahan harus melalui pemeriksaan kode dan pengujian sebelum digabungkan ke branch `main`.

---
Dokumen kontribusi proyek Sistem Informasi Mahasiswa (SIM).
