<?php

namespace Tests\Feature;

use App\Models\Prodi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdiAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_crud_prodi_and_mahasiswa_is_forbidden(): void
    {
        $operator = User::factory()->operator()->create();
        $mahasiswa = User::factory()->create();

        $this->actingAs($mahasiswa)->get(route('prodi.index'))->assertForbidden();

        $this->actingAs($operator)
            ->post(route('prodi.store'), [
                'kode' => 'bd',
                'nama' => 'Bisnis Digital',
            ])
            ->assertRedirect(route('prodi.index'));

        $prodi = Prodi::where('kode', 'BD')->firstOrFail();
        $this->assertSame('Bisnis Digital', $prodi->nama);

        $this->actingAs($operator)
            ->put(route('prodi.update', $prodi->id), [
                'kode' => 'BD',
                'nama' => 'Bisnis Digital Terapan',
            ])
            ->assertRedirect(route('prodi.index'));

        $this->assertDatabaseHas('prodis', ['id' => $prodi->id, 'nama' => 'Bisnis Digital Terapan']);

        $this->actingAs($operator)
            ->delete(route('prodi.destroy', $prodi->id))
            ->assertRedirect(route('prodi.index'));

        $this->assertDatabaseMissing('prodis', ['id' => $prodi->id]);
    }

    public function test_only_admin_can_manage_users_and_toggle_status(): void
    {
        $admin = User::factory()->admin()->create();
        $operator = User::factory()->operator()->create();
        $target = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'is_active' => true]);

        $this->actingAs($operator)->get(route('users.index'))->assertForbidden();

        $this->actingAs($admin)->get(route('users.index'))->assertOk();

        $this->actingAs($admin)
            ->patch(route('users.toggle-active', $target->id))
            ->assertRedirect(route('users.index'));

        $this->assertFalse($target->fresh()->is_active);

        $this->actingAs($admin)
            ->put(route('users.update', $target->id), [
                'name' => $target->name,
                'email' => $target->email,
                'role' => User::ROLE_OPERATOR,
                'is_active' => '1',
            ])
            ->assertRedirect(route('users.index'));

        $this->assertSame(User::ROLE_OPERATOR, $target->fresh()->role);
        $this->assertTrue($target->fresh()->is_active);
    }

    public function test_dashboard_renders_cleanly_even_when_empty(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Akademik')
            ->assertSee('Belum ada data mahasiswa');
    }
}
