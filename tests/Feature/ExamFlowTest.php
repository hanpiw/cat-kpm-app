<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ExamFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_participant_can_start_exam_with_100_questions(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $response = $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $this->assertDatabaseHas('exam_attempts', [
            'participant_id' => $participant->id,
            'exam_id' => $exam->id,
            'status' => 'in_progress',
        ]);

        $attempt = ExamAttempt::where('participant_id', $participant->id)->first();
        $response->assertRedirect("/participant/attempts/{$attempt->id}");

        // Verifikasi tepat 100 soal snapshot dibuat
        $this->assertEquals(100, $attempt->attemptQuestions()->count());
        $this->assertEquals(400, \App\Models\AttemptQuestionOption::count());
    }

    public function test_participant_cannot_create_duplicate_attempt(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        // Start first time
        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");

        // Start second time
        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");

        // Should still only have 1 attempt
        $this->assertEquals(1, ExamAttempt::where('participant_id', $participant->id)->count());
    }

    public function test_current_question_endpoint_does_not_leak_answer_keys(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $attempt = ExamAttempt::where('participant_id', $participant->id)->first();

        $response = $this->actingAs($participant)->getJson("/participant/attempts/{$attempt->id}/current");

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'status',
            'attempt_id',
            'question_id',
            'sequence_no',
            'total_questions',
            'category_name',
            'question_text',
            'options',
            'deadline_at',
            'server_time',
            'is_answered',
        ]);

        // Verifikasi tidak ada kunci jawaban atau boolean is_correct di payload
        $content = $response->getContent();
        $this->assertStringNotContainsString('correct_option_id', $content);
        $this->assertStringNotContainsString('is_correct', $content);
        $this->assertStringNotContainsString('source_option_id', $content);
    }

    public function test_participant_can_change_answer_within_remaining_time(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $attempt = ExamAttempt::where('participant_id', $participant->id)->first();

        $currentData = $this->actingAs($participant)->getJson("/participant/attempts/{$attempt->id}/current")->json();
        $qId = $currentData['question_id'];
        $optId1 = $currentData['options'][0]['id'];
        $optId2 = $currentData['options'][1]['id'];

        // Submit answer pertama
        $res1 = $this->actingAs($participant)->postJson("/participant/attempts/{$attempt->id}/answer", [
            'attempt_question_id' => $qId,
            'selected_option_id' => $optId1,
        ]);
        $res1->assertStatus(200);
        $res1->assertJson(['success' => true]);

        $this->assertDatabaseHas('attempt_questions', [
            'id' => $qId,
            'selected_attempt_option_id' => $optId1,
            'status' => 'answered',
        ]);

        // Mengubah pilihan ke opsi kedua selama sisa waktu masih ada
        $res2 = $this->actingAs($participant)->postJson("/participant/attempts/{$attempt->id}/answer", [
            'attempt_question_id' => $qId,
            'selected_option_id' => $optId2,
        ]);
        $res2->assertStatus(200);
        $res2->assertJson(['success' => true]);

        // Jawaban harus terupdate ke opsi kedua
        $this->assertDatabaseHas('attempt_questions', [
            'id' => $qId,
            'selected_attempt_option_id' => $optId2,
            'status' => 'answered',
        ]);
    }

    public function test_participant_can_start_new_attempt_after_admin_reset(): void
    {
        $admin = User::where('role', 'admin')->first();
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        // Peserta mulai ujian
        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $attempt1 = ExamAttempt::where('participant_id', $participant->id)->first();
        $this->assertEquals(1, $attempt1->attempt_number);

        // Admin reset attempt milik peserta
        $resReset = $this->actingAs($admin)->post("/admin/results/{$attempt1->id}/reset", [
            'reason' => 'Perangkat peserta mati saat ujian',
        ]);
        $resReset->assertSessionHas('success');

        $this->assertEquals('reset', $attempt1->fresh()->status);

        // Peserta buka dashboard: harus menampilkan banner reset dan tombol mulai sesi ujian ulang
        $resDash = $this->actingAs($participant)->get('/participant/dashboard');
        $resDash->assertStatus(200);
        $resDash->assertSee('Sesi Ujian Anda Telah Direset oleh Administrator');
        $resDash->assertSee('Mulai Sesi Ujian Ulang Sekarang');

        // Peserta memulai sesi ujian ulang: harus membuat attempt #2
        $resStart = $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $resStart->assertRedirect();

        $attempt2 = ExamAttempt::where('participant_id', $participant->id)->where('attempt_number', 2)->first();
        $this->assertNotNull($attempt2);
        $this->assertEquals('in_progress', $attempt2->status);
    }

    public function test_idor_protection_participant_cannot_access_other_attempt(): void
    {
        $p1 = User::where('username', 'peserta01')->first();
        $p2 = User::where('username', 'peserta02')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $this->actingAs($p1)->post("/participant/exams/{$exam->id}/start");
        $attempt1 = ExamAttempt::where('participant_id', $p1->id)->first();

        // Peserta 2 mencoba akses attempt Peserta 1
        $response = $this->actingAs($p2)->get("/participant/attempts/{$attempt1->id}");
        $response->assertStatus(403);

        $responseJson = $this->actingAs($p2)->getJson("/participant/attempts/{$attempt1->id}/current");
        $responseJson->assertStatus(403);
    }
}
