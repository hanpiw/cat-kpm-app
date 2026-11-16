<?php

namespace Tests\Feature;

use App\Models\AttemptQuestion;
use App\Models\Category;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\Question;
use App\Models\QuestionAnswerKey;
use App\Models\QuestionOption;
use App\Models\User;
use App\Services\ExamAttemptService;
use App\Services\GradingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Question100GradingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(\Database\Seeders\CategorySeeder::class);
        $this->seed(\Database\Seeders\QuestionSeeder::class);
        $this->seed(\Database\Seeders\UserSeeder::class);
        $this->seed(\Database\Seeders\ExamSeeder::class);
    }

    public function test_question_100_answered_b_is_graded_as_correct_even_with_type_differences(): void
    {
        $participant = User::where('role', 'participant')->first();
        $exam = Exam::first();

        $service = app(ExamAttemptService::class);
        $gradingService = app(GradingService::class);

        $attempt = $service->startAttempt($participant, $exam);

        // Cari AttemptQuestion untuk soal nomor 100
        $attQ100 = AttemptQuestion::where('attempt_id', $attempt->id)
            ->where('sequence_no', 100)
            ->firstOrFail();

        $this->assertEquals(100, $attQ100->question_id);

        // Ambil opsi B untuk soal nomor 100
        $optB = $attQ100->options()->where('option_label_snapshot', 'B')->firstOrFail();
        $this->assertEquals(398, $optB->source_option_id);

        // Simulasikan pemilihan jawaban B oleh peserta
        $attQ100->update([
            'question_started_at' => now(),
            'deadline_at' => now()->addSeconds(30),
            'selected_attempt_option_id' => $optB->id,
            'status' => 'answered',
            'answered_at' => now(),
        ]);

        // Jalankan penilaian
        $gradingService->grade($attempt);

        $attQ100->refresh();
        $this->assertTrue($attQ100->is_correct, 'Soal 100 dengan jawaban B harus dinilai is_correct = true');
        $this->assertEquals('answered', $attQ100->status);
    }

    public function test_admin_can_regrade_attempt_and_fix_score(): void
    {
        $admin = User::where('role', 'admin')->first();
        $participant = User::where('role', 'participant')->first();
        $exam = Exam::first();

        $service = app(ExamAttemptService::class);
        $gradingService = app(GradingService::class);

        $attempt = $service->startAttempt($participant, $exam);

        $attQ100 = AttemptQuestion::where('attempt_id', $attempt->id)
            ->where('sequence_no', 100)
            ->firstOrFail();

        $optB = $attQ100->options()->where('option_label_snapshot', 'B')->firstOrFail();

        // Sengaja simulasikan kondisi bug lama: peserta pilih B tapi is_correct salah
        $attQ100->update([
            'selected_attempt_option_id' => $optB->id,
            'status' => 'answered',
            'is_correct' => false,
        ]);

        $attempt->update([
            'status' => 'completed',
            'total_correct' => 0,
            'total_wrong' => 1,
            'score' => 0,
        ]);

        // Admin panggil endpoint regrade
        $response = $this->actingAs($admin)->post(route('admin.results.regrade', $attempt));
        $response->assertSessionHas('success');

        $attQ100->refresh();
        $attempt->refresh();

        $this->assertTrue($attQ100->is_correct, 'Setelah regrade, soal 100 harus menjadi true');
        $this->assertEquals(1, $attempt->total_correct);
        $this->assertEquals(1.0, (float) $attempt->score);
    }
}
