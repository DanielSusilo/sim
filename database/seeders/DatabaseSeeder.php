<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $prodis = [
            ['kode' => 'TI', 'nama' => 'Teknik Informatika'],
            ['kode' => 'SI', 'nama' => 'Sistem Informasi'],
            ['kode' => 'MI', 'nama' => 'Manajemen Informatika'],
            ['kode' => 'BD', 'nama' => 'Bisnis Digital'],
        ];

        $prodiMap = [];
        foreach ($prodis as $item) {
            $prodiMap[$item['kode']] = Prodi::firstOrCreate(
                ['kode' => $item['kode']],
                ['nama' => $item['nama']]
            );
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@sim.ac.id'],
            [
                'name' => 'Administrator SIM',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator@sim.ac.id'],
            [
                'name' => 'Operator Akademik',
                'password' => Hash::make('password'),
                'role' => User::ROLE_OPERATOR,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $mhsUser = User::firstOrCreate(
            ['email' => 'mahasiswa@sim.ac.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => User::ROLE_MAHASISWA,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (Mahasiswa::count() === 0) {
            $mhs = Mahasiswa::create([
                'user_id' => $mhsUser->id,
                'nim' => '2024010001',
                'nama' => 'Raka Pratama',
                'prodi_id' => $prodiMap['TI']->id,
                'prodi' => $prodiMap['TI']->nama,
                'angkatan' => '2024',
                'email' => 'mahasiswa@sim.ac.id',
                'alamat' => 'Jl. Merdeka No. 10, Bandung',
            ]);

            Mahasiswa::create([
                'nim' => '2023020002',
                'nama' => 'Nadia Kusuma',
                'prodi_id' => $prodiMap['SI']->id,
                'prodi' => $prodiMap['SI']->nama,
                'angkatan' => '2023',
                'email' => 'nadia.kusuma@sim.ac.id',
                'alamat' => 'Jl. Diponegoro No. 25, Surabaya',
            ]);

            Mahasiswa::create([
                'nim' => '2025010003',
                'nama' => 'Dimas Wijaya',
                'prodi_id' => $prodiMap['TI']->id,
                'prodi' => $prodiMap['TI']->nama,
                'angkatan' => '2025',
                'email' => 'dimas.wijaya@sim.ac.id',
                'alamat' => 'Jl. Sudirman No. 88, Jakarta',
            ]);

            ActivityLog::record('seed', 'Inisialisasi data awal SIM', $mhs, $admin->id);
        }
    }
}
