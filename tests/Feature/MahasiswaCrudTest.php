<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MahasiswaCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_create_view_update_and_delete_mahasiswa(): void
    {
        $admin = User::factory()->admin()->create();
        $prodi = Prodi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);

        $this->actingAs($admin)
            ->post(route('mahasiswa.store'), [
                'nim' => '2024010099',
                'nama' => 'Siti Aisyah',
                'prodi_id' => $prodi->id,
                'angkatan' => '2024',
                'email' => 'siti@sim.ac.id',
                'alamat' => 'Jl. Asia Afrika No. 1',
            ])
            ->assertRedirect(route('mahasiswa.index'));

        $mhs = Mahasiswa::where('nim', '2024010099')->firstOrFail();
        $this->assertSame($prodi->id, $mhs->prodi_id);

        $this->actingAs($admin)
            ->get(route('mahasiswa.show', $mhs->id))
            ->assertOk()
            ->assertSee('Siti Aisyah');

        $this->actingAs($admin)
            ->put(route('mahasiswa.update', $mhs->id), [
                'nim' => '2024010099',
                'nama' => 'Siti Aisyah Putri',
                'prodi_id' => $prodi->id,
                'angkatan' => '2024',
                'email' => 'siti@sim.ac.id',
                'alamat' => 'Jl. Asia Afrika No. 2',
            ])
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseHas('mahasiswas', ['id' => $mhs->id, 'nama' => 'Siti Aisyah Putri']);

        $this->actingAs($admin)
            ->delete(route('mahasiswa.destroy', $mhs->id))
            ->assertRedirect(route('mahasiswa.index'));

        $this->assertDatabaseMissing('mahasiswas', ['id' => $mhs->id]);
    }

    public function test_duplicate_nim_and_email_are_rejected(): void
    {
        $operator = User::factory()->operator()->create();
        $prodi = Prodi::create(['kode' => 'SI', 'nama' => 'Sistem Informasi']);

        Mahasiswa::create([
            'nim' => '2024020001',
            'nama' => 'Budi Santoso',
            'prodi_id' => $prodi->id,
            'prodi' => $prodi->nama,
            'angkatan' => '2024',
            'email' => 'budi@sim.ac.id',
            'alamat' => 'Jakarta',
        ]);

        $this->actingAs($operator)
            ->post(route('mahasiswa.store'), [
                'nim' => '2024020001',
                'nama' => 'Duplikat',
                'prodi_id' => $prodi->id,
                'angkatan' => '2024',
                'email' => 'budi@sim.ac.id',
                'alamat' => 'Bandung',
            ])
            ->assertSessionHasErrors(['nim', 'email']);
    }

    public function test_mahasiswa_role_can_only_view_own_record_and_cannot_modify(): void
    {
        $prodi = Prodi::create(['kode' => 'TI', 'nama' => 'Teknik Informatika']);
        $userA = User::factory()->create(['email' => 'mhs-a@sim.ac.id']);
        $userB = User::factory()->create(['email' => 'mhs-b@sim.ac.id']);

        $mhsA = Mahasiswa::create([
            'user_id' => $userA->id,
            'nim' => '2024010001',
            'nama' => 'Mahasiswa A',
            'prodi_id' => $prodi->id,
            'prodi' => $prodi->nama,
            'angkatan' => '2024',
            'email' => 'mhs-a@sim.ac.id',
            'alamat' => 'Bandung',
        ]);

        $mhsB = Mahasiswa::create([
            'user_id' => $userB->id,
            'nim' => '2024010002',
            'nama' => 'Mahasiswa B',
            'prodi_id' => $prodi->id,
            'prodi' => $prodi->nama,
            'angkatan' => '2024',
            'email' => 'mhs-b@sim.ac.id',
            'alamat' => 'Surabaya',
        ]);

        $this->actingAs($userA)->get(route('mahasiswa.show', $mhsA->id))->assertOk();
        $this->actingAs($userA)->get(route('mahasiswa.show', $mhsB->id))->assertForbidden();
        $this->actingAs($userA)->get(route('mahasiswa.create'))->assertForbidden();
        $this->actingAs($userA)->delete(route('mahasiswa.destroy', $mhsA->id))->assertForbidden();
    }
}
