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

    public function test_participant_can_view_dashboard_successfully(): void
    {
        $participant = User::where('role', 'participant')->first();
        $response = $this->actingAs($participant)->get('/participant/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ujian CAT KPM');
        $response->assertSee($participant->name);
    }

    public function test_participant_dashboard_handles_no_exam_gracefully(): void
    {
        \App\Models\Exam::query()->delete();
        $participant = User::where('role', 'participant')->first();
        $response = $this->actingAs($participant)->get('/participant/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Belum ada sesi ujian CAT KPM yang aktif');
    }

    public function test_participant_dashboard_handles_completed_attempt(): void
    {
        $participant = User::where('role', 'participant')->first();
        $exam = \App\Models\Exam::first();

        \App\Models\ExamAttempt::create([
            'exam_id' => $exam->id,
            'participant_id' => $participant->id,
            'attempt_number' => 1,
            'status' => 'completed',
            'started_at' => now(),
            'finished_at' => now(),
            'score' => 95.0,
        ]);

        $response = $this->actingAs($participant)->get('/participant/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ujian Anda Telah Selesai');
        $response->assertSee('95 / 100');
    }

    public function test_participant_dashboard_handles_expired_attempt(): void
    {
        $participant = User::where('role', 'participant')->first();
        $exam = \App\Models\Exam::first();

        \App\Models\ExamAttempt::create([
            'exam_id' => $exam->id,
            'participant_id' => $participant->id,
            'attempt_number' => 1,
            'status' => 'expired',
            'started_at' => now()->subMinutes(30),
            'finished_at' => now(),
            'score' => 60.0,
        ]);

        $response = $this->actingAs($participant)->get('/participant/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Ujian Anda Telah Selesai (Waktu Habis)');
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
