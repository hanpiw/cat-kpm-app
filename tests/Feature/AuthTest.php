<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('CAT KPM');
    }

    public function test_admin_can_login(): void
    {
        $response = $this->post('/login', [
            'login_id' => 'admin',
            'password' => 'admin123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/admin/dashboard');
    }

    public function test_participant_can_login_with_username_and_code(): void
    {
        // Login with username
        $response = $this->post('/login', [
            'login_id' => 'peserta01',
            'password' => 'password123',
        ]);
        $this->assertAuthenticated();
        $response->assertRedirect('/participant/dashboard');

        // Logout
        $this->post('/logout');
        $this->assertGuest();

        // Login with participant_code
        $response = $this->post('/login', [
            'login_id' => 'PMR-001',
            'password' => 'password123',
        ]);
        $this->assertAuthenticated();
        $response->assertRedirect('/participant/dashboard');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::where('username', 'peserta01')->first();
        $user->update(['is_active' => false]);

        $response = $this->post('/login', [
            'login_id' => 'peserta01',
            'password' => 'password123',
        ]);

        $this->assertGuest();
        $response->assertSessionHas('error');
    }

    public function test_participant_cannot_access_admin_dashboard(): void
    {
        $participant = User::where('role', 'participant')->first();

        $response = $this->actingAs($participant)->get('/admin/dashboard');
        $response->assertRedirect('/participant/dashboard');
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect('/login');

        $response = $this->get('/participant/dashboard');
        $response->assertRedirect('/login');
    }
}
