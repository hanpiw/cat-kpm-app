<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\AttemptQuestion;
use Illuminate\Foundation\Testing\RefreshDatabase;

class SecurityAndEdgeCasesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_submit_answer_after_deadline_is_rejected_as_timeout(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $attempt = ExamAttempt::where('participant_id', $participant->id)->first();

        $attQ = $attempt->attemptQuestions()->first();
        // Manipulate deadline to be in the past
        $attQ->update([
            'deadline_at' => now()->subSeconds(5),
        ]);

        $opt = $attQ->options()->first();

        $response = $this->actingAs($participant)->postJson("/participant/attempts/{$attempt->id}/answer", [
            'attempt_question_id' => $attQ->id,
            'selected_option_id' => $opt->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
            'timeout' => true,
        ]);

        $attQ->refresh();
        $this->assertEquals('timed_out', $attQ->status);
        $this->assertNull($attQ->selected_attempt_option_id);
    }

    public function test_option_from_another_question_is_rejected(): void
    {
        $participant = User::where('username', 'peserta01')->first();
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        $this->actingAs($participant)->post("/participant/exams/{$exam->id}/start");
        $attempt = ExamAttempt::where('participant_id', $participant->id)->first();

        $attQ1 = $attempt->attemptQuestions()->where('sequence_no', 1)->first();
        $attQ2 = $attempt->attemptQuestions()->where('sequence_no', 2)->first();

        $optQ2 = $attQ2->options()->first();

        // Submit option of Question 2 into Question 1
        $response = $this->actingAs($participant)->postJson("/participant/attempts/{$attempt->id}/answer", [
            'attempt_question_id' => $attQ1->id,
            'selected_option_id' => $optQ2->id,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => false,
            'message' => 'Pilihan jawaban tidak valid.',
        ]);
    }

    public function test_xss_payload_in_question_is_escaped_in_blade(): void
    {
        $admin = User::where('role', 'admin')->first();

        // Insert question with malicious script tag
        $cat = \App\Models\Category::first();
        $q = \App\Models\Question::create([
            'category_id' => $cat->id,
            'created_by' => $admin->id,
            'question_text' => '<script>alert("XSS")</script>',
            'status' => 'published',
        ]);

        $response = $this->actingAs($admin)->get('/admin/questions?search=XSS');
        $response->assertStatus(200);
        $response->assertSee('&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;', false);
    }
}
