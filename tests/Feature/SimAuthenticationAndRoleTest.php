<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SimAuthenticationAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_registration_always_assigns_mahasiswa_role_and_hashes_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Mahasiswa Baru',
            'email' => 'baru@sim.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin', // Attempted privilege escalation must be ignored
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertAuthenticated();

        $user = User::where('email', 'baru@sim.ac.id')->firstOrFail();
        $this->assertSame(User::ROLE_MAHASISWA, $user->role);
        $this->assertTrue($user->is_active);
        $this->assertTrue(Hash::check('password123', $user->password));
    }

    public function test_registration_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'dup@sim.ac.id']);

        $response = $this->post('/register', [
            'name' => 'Duplikat',
            'email' => 'dup@sim.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'nonaktif@sim.ac.id',
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_authenticated_user_cannot_access_login_or_register(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect(route('dashboard', absolute: false));
        $this->actingAs($user)->get('/register')->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_guest_is_redirected_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/mahasiswa')->assertRedirect('/login');
        $this->get('/prodi')->assertRedirect('/login');
        $this->get('/users')->assertRedirect('/login');
    }
}
