<?php

namespace App\Services;

use App\Models\ExamAttempt;
use App\Models\QuestionAnswerKey;
use Illuminate\Support\Facades\DB;

class GradingService
{
    /**
     * Menghitung nilai attempt secara idempotent dan transaksional.
     */
    public function grade(ExamAttempt $attempt): ExamAttempt
    {
        if ($attempt->status === 'completed') {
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
                // Jika belum dijawab atau timeout
                if ($attQ->selected_attempt_option_id === null || $attQ->status === 'timed_out') {
                    $attQ->status = 'timed_out';
                    $attQ->is_correct = false;
                    $attQ->save();
                    $totalUnanswered++;
                    continue;
                }

                // Cek jawaban
                $selectedSourceOptId = $attQ->selectedOption ? $attQ->selectedOption->source_option_id : null;
                $correctSourceOptId = $attQ->question && $attQ->question->answerKey 
                    ? $attQ->question->answerKey->correct_option_id 
                    : null;

                if ($selectedSourceOptId && $selectedSourceOptId === $correctSourceOptId) {
                    $attQ->is_correct = true;
                    $totalCorrect++;
                } else {
                    $attQ->is_correct = false;
                    $totalWrong++;
                }

                $attQ->save();
            }

            // 2 poin per soal benar, maksimum 100
            $score = $totalCorrect * 2;

            $attempt->update([
                'status' => 'completed',
                'finished_at' => now(),
                'total_correct' => $totalCorrect,
                'total_wrong' => $totalWrong,
                'total_unanswered' => $totalUnanswered,
                'score' => $score,
            ]);

            return $attempt;
        });
    }
}
