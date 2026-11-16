<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\GradingService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GradingAndConcurrentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_three_participants_can_take_exam_concurrently(): void
    {
        $participants = [
            User::where('username', 'peserta01')->first(),
            User::where('username', 'peserta02')->first(),
            User::where('username', 'peserta03')->first(),
        ];

        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        // Ketiga peserta memulai ujian secara bersamaan
        foreach ($participants as $p) {
            $res = $this->actingAs($p)->post("/participant/exams/{$exam->id}/start");
            $res->assertStatus(302);
        }

        $this->assertEquals(3, ExamAttempt::where('exam_id', $exam->id)->count());

        // Peserta 1 menyelesaikan dengan 10 soal dijawab benar
        $attempt1 = ExamAttempt::where('participant_id', $participants[0]->id)->first();
        $qList1 = $attempt1->attemptQuestions()->with('question.answerKey.correctOption')->take(10)->get();

        foreach ($qList1 as $attQ) {
            $sourceCorrectId = $attQ->question->answerKey->correct_option_id;
            $attOpt = $attQ->options()->where('source_option_id', $sourceCorrectId)->first();

            $this->actingAs($participants[0])->postJson("/participant/attempts/{$attempt1->id}/answer", [
                'attempt_question_id' => $attQ->id,
                'selected_option_id' => $attOpt->id,
            ]);
        }

        // Lakukan grading untuk Peserta 1
        $gradingService = app(GradingService::class);
        $gradingService->grade($attempt1);

        $attempt1->refresh();
        $this->assertEquals('completed', $attempt1->status);
        $this->assertEquals(10, $attempt1->total_correct);
        $this->assertEquals(10.0, $attempt1->score); // 10 / 100 * 100 = 10
        $this->assertEquals(90, $attempt1->total_unanswered); // 100 - 10 = 90

        // Admin dapat melihat hasil peserta 1
        $admin = User::where('role', 'admin')->first();
        $adminRes = $this->actingAs($admin)->get('/admin/results');
        $adminRes->assertStatus(200);
        $adminRes->assertSee('Peserta 01');
        $adminRes->assertSee('10');

        // Admin dapat mengekspor rekap CSV
        $exportRes = $this->actingAs($admin)->get('/admin/results/export');
        $exportRes->assertStatus(200);
        $this->assertStringContainsString('text/csv', $exportRes->headers->get('Content-Type'));

        // Admin dapat mereset attempt peserta 1
        $resetRes = $this->actingAs($admin)->post("/admin/results/{$attempt1->id}/reset", [
            'reason' => 'Uji coba rehearsal reset panitia',
        ]);
        $resetRes->assertStatus(302);

        $attempt1->refresh();
        $this->assertEquals('reset', $attempt1->status);

        // Peserta 1 sekarang dapat membuat attempt kedua (#2)
        $this->actingAs($participants[0])->post("/participant/exams/{$exam->id}/start");
        $newAttempt = ExamAttempt::where('participant_id', $participants[0]->id)
            ->where('status', 'in_progress')
            ->first();
        $this->assertNotNull($newAttempt);
        $this->assertEquals(2, $newAttempt->attempt_number);
    }
}
