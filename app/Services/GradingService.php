<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\QuestionAnswerKey;
use Illuminate\Support\Facades\DB;

class GradingService
{
    /**
     * Menghitung nilai attempt secara idempotent dan transaksional.
     * 
     * @param ExamAttempt $attempt
     * @param bool $force Jika true, paksa hitung ulang nilai meskipun status attempt sudah completed.
     */
    public function grade(ExamAttempt $attempt, bool $force = false): ExamAttempt
    {
        if ($attempt->status === 'completed' && !$force) {
            return $attempt;
        }

        return DB::transaction(function () use ($attempt) {
            $attemptQuestions = $attempt->attemptQuestions()
                ->with(['selectedOption', 'question.answerKey'])
                ->get();

            $totalCorrect = 0;
            $totalWrong = 0;
            $totalUnanswered = 0;

            foreach ($attemptQuestions as $attQ) {
                // Jika belum ada opsi yang dipilih sama sekali
                if ($attQ->selected_attempt_option_id === null) {
                    $attQ->status = 'timed_out';
                    $attQ->is_correct = false;
                    $attQ->save();
                    $totalUnanswered++;
                    continue;
                }

                // Jika peserta sudah memilih opsi, pastikan status tercatat 'answered'
                if ($attQ->status !== 'answered') {
                    $attQ->status = 'answered';
                }

                // Cek jawaban: Ambil source option ID peserta
                $selectedSourceOptId = $attQ->selectedOption ? (int) $attQ->selectedOption->source_option_id : null;

                // Ambil ID opsi kunci jawaban resmi (dengan fallback aman ke query langsung jika relasi belum termuat)
                $correctSourceOptId = null;
                if ($attQ->question && $attQ->question->answerKey) {
                    $correctSourceOptId = (int) $attQ->question->answerKey->correct_option_id;
                } elseif ($attQ->question_id) {
                    $keyVal = QuestionAnswerKey::where('question_id', $attQ->question_id)->value('correct_option_id');
                    $correctSourceOptId = $keyVal !== null ? (int) $keyVal : null;
                }

                // Bandingkan secara type-safe (integer vs integer)
                if ($selectedSourceOptId !== null && $correctSourceOptId !== null && $selectedSourceOptId === $correctSourceOptId) {
                    $attQ->is_correct = true;
                    $totalCorrect++;
                } else {
                    $attQ->is_correct = false;
                    $totalWrong++;
                }

                $attQ->save();
            }

            // Nilai dihitung proporsional pada skala 100 (misal: 50 soal -> 2 poin/soal, 100 soal -> 1 poin/soal)
            $totalCount = $attemptQuestions->count();
            $score = $totalCount > 0 ? round(($totalCorrect / $totalCount) * 100, 2) : 0.00;

            $attempt->update([
                'status' => 'completed',
                'finished_at' => $attempt->finished_at ?? now(),
                'total_correct' => $totalCorrect,
                'total_wrong' => $totalWrong,
                'total_unanswered' => $totalUnanswered,
                'score' => $score,
            ]);

            return $attempt;
        });
    }
}
