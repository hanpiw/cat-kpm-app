<?php

namespace App\Services;

use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Models\AttemptQuestion;
use App\Models\AttemptQuestionOption;
use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Exception;

class ExamAttemptService
{
    protected GradingService $gradingService;

    public function __construct(GradingService $gradingService)
    {
        $this->gradingService = $gradingService;
    }

    /**
     * Memulai atau memulihkan attempt untuk peserta.
     */
    public function startAttempt(User $participant, Exam $exam): ExamAttempt
    {
        // 1. Cek apakah ada attempt in_progress yang masih berjalan
        $activeAttempt = ExamAttempt::where('exam_id', $exam->id)
            ->where('participant_id', $participant->id)
            ->where('status', 'in_progress')
            ->first();

        if ($activeAttempt) {
            // Periksa apakah overall deadline sudah lewat
            if ($activeAttempt->overall_deadline_at && now()->greaterThanOrEqualTo($activeAttempt->overall_deadline_at)) {
                return $this->gradingService->grade($activeAttempt);
            }
            return $activeAttempt;
        }

        // 2. Cek apakah sudah ada attempt selesai dan belum di-reset admin
        $hasCompleted = ExamAttempt::where('exam_id', $exam->id)
            ->where('participant_id', $participant->id)
            ->whereIn('status', ['completed', 'expired'])
            ->exists();

        if ($hasCompleted) {
            throw new Exception('Anda sudah menyelesaikan ujian ini. Satu peserta hanya diperbolehkan satu kali attempt.');
        }

        // Hitung nomor attempt
        $lastAttemptNum = ExamAttempt::where('exam_id', $exam->id)
            ->where('participant_id', $participant->id)
            ->max('attempt_number');
        $attemptNumber = $lastAttemptNum ? $lastAttemptNum + 1 : 1;

        // 3. Susun soal berdasarkan konfigurasi kategori ujian (exam_categories)
        $examCategories = $exam->examCategories()->with('category')->orderBy('sort_order')->get();
        $allQuestions = collect();

        if ($examCategories->isNotEmpty()) {
            foreach ($examCategories as $ec) {
                $categoryQuestions = Question::with('options')
                    ->where('category_id', $ec->category_id)
                    ->where('status', 'published')
                    ->orderBy('id')
                    ->take($ec->question_count)
                    ->get();

                if ($categoryQuestions->count() < $ec->question_count) {
                    $catName = $ec->category->name ?? 'Kategori #' . $ec->category_id;
                    throw new Exception("Komposisi bank soal belum lengkap (membutuhkan {$ec->question_count} soal untuk {$catName}, tersedia {$categoryQuestions->count()}). Hubungi panitia.");
                }

                $allQuestions = $allQuestions->concat($categoryQuestions);
            }
        } else {
            $catKep = Category::where('slug', 'kepalangmerahan')->firstOrFail();
            $catHpi = Category::where('slug', 'hpi')->firstOrFail();
            $catSa = Category::where('slug', 'safer-access')->orWhere('slug', 'server-access')->firstOrFail();

            $targetCount = $exam->total_questions ?? 100;
            $countKep = (int) round($targetCount * 0.40);
            $countHpi = (int) round($targetCount * 0.30);
            $countSa = $targetCount - ($countKep + $countHpi);

            $questionsKep = Question::with('options')->where('category_id', $catKep->id)->where('status', 'published')->orderBy('id')->take($countKep)->get();
            $questionsHpi = Question::with('options')->where('category_id', $catHpi->id)->where('status', 'published')->orderBy('id')->take($countHpi)->get();
            $questionsSa = Question::with('options')->where('category_id', $catSa->id)->where('status', 'published')->orderBy('id')->take($countSa)->get();

            if ($questionsKep->count() < $countKep || $questionsHpi->count() < $countHpi || $questionsSa->count() < $countSa) {
                throw new Exception("Komposisi bank soal belum lengkap (membutuhkan {$countKep} Kepalangmerahan, {$countHpi} HPI, {$countSa} Safer Access). Hubungi panitia.");
            }

            $allQuestions = $questionsKep->concat($questionsHpi)->concat($questionsSa);
        }

        return DB::transaction(function () use ($participant, $exam, $attemptNumber, $allQuestions) {
            $now = now();
            $overallDeadline = (clone $now)->addMinutes($exam->duration_minutes ?? 25);

            $attempt = ExamAttempt::create([
                'exam_id' => $exam->id,
                'participant_id' => $participant->id,
                'attempt_number' => $attemptNumber,
                'status' => 'in_progress',
                'started_at' => $now,
                'overall_deadline_at' => $overallDeadline,
            ]);

            $seq = 1;
            foreach ($allQuestions as $q) {
                $isFirst = ($seq === 1);
                $qStartedAt = $isFirst ? $now : null;
                $qDeadlineAt = $isFirst 
                    ? min((clone $now)->addSeconds($exam->seconds_per_question ?? 30), $overallDeadline)
                    : null;

                $attQ = AttemptQuestion::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $q->id,
                    'sequence_no' => $seq,
                    'question_text_snapshot' => $q->question_text,
                    'status' => 'pending',
                    'question_started_at' => $qStartedAt,
                    'deadline_at' => $qDeadlineAt,
                ]);

                foreach ($q->options as $opt) {
                    AttemptQuestionOption::create([
                        'attempt_question_id' => $attQ->id,
                        'source_option_id' => $opt->id,
                        'option_label_snapshot' => $opt->option_label,
                        'option_text_snapshot' => $opt->option_text,
                        'sort_order' => $opt->sort_order,
                    ]);
                }

                $seq++;
            }

            return $attempt;
        });
    }

    /**
     * Mengambil data soal aktif saat ini beserta batas waktu server.
     */
    public function getCurrentQuestionData(ExamAttempt $attempt): array
    {
        // 1. Cek status attempt
        if ($attempt->status !== 'in_progress') {
            return [
                'status' => 'completed',
                'redirect' => route('participant.attempt.result', $attempt),
            ];
        }

        $now = now();

        // 2. Cek apakah deadline total 25 menit terlewati
        if ($attempt->overall_deadline_at && $now->greaterThanOrEqualTo($attempt->overall_deadline_at)) {
            $this->gradingService->grade($attempt);
            return [
                'status' => 'completed',
                'redirect' => route('participant.attempt.result', $attempt),
            ];
        }

        // 3. Ambil soal yang aktif (memiliki question_started_at tapi belum di-advance atau pending/answered)
        $currentQ = AttemptQuestion::where('attempt_id', $attempt->id)
            ->whereNotNull('question_started_at')
            ->orderByDesc('sequence_no')
            ->first();

        if (!$currentQ) {
            // Soal pertama belum diaktifkan (safety check)
            $currentQ = AttemptQuestion::where('attempt_id', $attempt->id)
                ->where('sequence_no', 1)
                ->firstOrFail();

            $deadline = min((clone $now)->addSeconds(30), $attempt->overall_deadline_at);
            $currentQ->update([
                'question_started_at' => $now,
                'deadline_at' => $deadline,
            ]);
        }

        // 4. Cek apakah deadline soal aktif ini sudah terlewati saat dimuat ulang (reconcile)
        if ($currentQ->deadline_at && $now->greaterThanOrEqualTo($currentQ->deadline_at)) {
            if ($currentQ->status === 'pending') {
                $currentQ->update([
                    'status' => 'timed_out',
                    'is_correct' => false,
                ]);
            }

            // Otomatis advance ke soal berikutnya
            $next = $this->advanceToNextQuestion($attempt, $currentQ);
            if (!$next) {
                return [
                    'status' => 'completed',
                    'redirect' => route('participant.attempt.result', $attempt),
                ];
            }
            $currentQ = $next;
        }

        // Ambil kategori untuk penanda section UI
        $categoryName = $currentQ->question && $currentQ->question->category 
            ? $currentQ->question->category->name 
            : 'Materi KPM';

        // Opsi jawaban (TANPA bocoran kunci jawaban!)
        $options = $currentQ->options()->orderBy('sort_order')->get()->map(function ($opt) {
            return [
                'id' => $opt->id,
                'label' => $opt->option_label_snapshot,
                'text' => $opt->option_text_snapshot,
            ];
        });

        $totalQuestions = $attempt->exam->total_questions ?? $attempt->attemptQuestions()->count();

        return [
            'status' => 'in_progress',
            'attempt_id' => $attempt->id,
            'question_id' => $currentQ->id,
            'sequence_no' => $currentQ->sequence_no,
            'total_questions' => $totalQuestions,
            'category_name' => $categoryName,
            'question_text' => $currentQ->question_text_snapshot,
            'options' => $options,
            'deadline_at' => $currentQ->deadline_at ? $currentQ->deadline_at->toIso8601String() : null,
            'server_time' => now()->toIso8601String(),
            'is_answered' => ($currentQ->status === 'answered'),
            'selected_option_id' => $currentQ->selected_attempt_option_id,
            'is_last' => ($currentQ->sequence_no >= $totalQuestions),
        ];
    }

    /**
     * Menyimpan pilihan jawaban peserta secara aman & idempotent.
     */
    public function submitAnswer(ExamAttempt $attempt, int $attemptQuestionId, int $selectedOptionId): array
    {
        if ($attempt->status !== 'in_progress') {
            return ['success' => false, 'message' => 'Sesi ujian telah berakhir.', 'status' => 'completed'];
        }

        $now = now();

        if ($attempt->overall_deadline_at && $now->greaterThanOrEqualTo($attempt->overall_deadline_at)) {
            $this->gradingService->grade($attempt);
            return ['success' => false, 'message' => 'Waktu keseluruhan ujian telah habis.', 'status' => 'completed'];
        }

        return DB::transaction(function () use ($attempt, $attemptQuestionId, $selectedOptionId, $now) {
            $attQ = AttemptQuestion::where('attempt_id', $attempt->id)
                ->where('id', $attemptQuestionId)
                ->lockForUpdate()
                ->firstOrFail();

            // Jika waktu soal sudah habis (diberikan toleransi latensi jaringan 3 detik agar jawaban klik detik akhir tetap tersimpan)
            $graceDeadline = $attQ->deadline_at ? (clone $attQ->deadline_at)->addSeconds(3) : null;
            if ($graceDeadline && $now->greaterThanOrEqualTo($graceDeadline)) {
                if ($attQ->selected_attempt_option_id === null && $attQ->status === 'pending') {
                    $attQ->update([
                        'status' => 'timed_out',
                        'is_correct' => false,
                    ]);
                }
                return [
                    'success' => false,
                    'message' => 'Waktu pengerjaan soal ini telah habis.',
                    'timeout' => true,
                ];
            }

            // Validasi opsi berasal dari snapshot soal ini
            $validOption = AttemptQuestionOption::where('attempt_question_id', $attQ->id)
                ->where('id', $selectedOptionId)
                ->first();

            if (!$validOption) {
                return ['success' => false, 'message' => 'Pilihan jawaban tidak valid.'];
            }

            // Simpan / perbarui jawaban selama sisa waktu soal masih ada
            $attQ->update([
                'selected_attempt_option_id' => $selectedOptionId,
                'answered_at' => $now,
                'status' => 'answered',
            ]);

            return [
                'success' => true,
                'message' => 'Jawaban berhasil disimpan. Anda masih dapat mengubah pilihan selama sisa waktu belum habis.',
                'selected_option_id' => $selectedOptionId,
            ];
        });
    }

    /**
     * Melanjutkan ke soal berikutnya atau menyelesaikan ujian.
     */
    public function advance(ExamAttempt $attempt): array
    {
        if ($attempt->status !== 'in_progress') {
            return [
                'status' => 'completed',
                'redirect' => route('participant.attempt.result', $attempt),
            ];
        }

        $now = now();

        if ($attempt->overall_deadline_at && $now->greaterThanOrEqualTo($attempt->overall_deadline_at)) {
            $this->gradingService->grade($attempt);
            return [
                'status' => 'completed',
                'redirect' => route('participant.attempt.result', $attempt),
            ];
        }

        return DB::transaction(function () use ($attempt, $now) {
            $currentQ = AttemptQuestion::where('attempt_id', $attempt->id)
                ->whereNotNull('question_started_at')
                ->orderByDesc('sequence_no')
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan konsistensi status soal: jika jawaban sudah tersimpan, status adalah answered
            if ($currentQ->selected_attempt_option_id !== null) {
                if ($currentQ->status !== 'answered') {
                    $currentQ->update(['status' => 'answered']);
                }
            } elseif ($currentQ->status === 'pending') {
                $currentQ->update([
                    'status' => 'timed_out',
                    'is_correct' => false,
                ]);
            }

            $nextQ = $this->advanceToNextQuestion($attempt, $currentQ);

            if (!$nextQ) {
                $this->gradingService->grade($attempt);
                return [
                    'status' => 'completed',
                    'redirect' => route('participant.attempt.result', $attempt),
                ];
            }

            return $this->getCurrentQuestionData($attempt);
        });
    }

    /**
     * Mengaktifkan soal berikutnya dalam rangkaian urutan attempt.
     */
    protected function advanceToNextQuestion(ExamAttempt $attempt, AttemptQuestion $currentQ): ?AttemptQuestion
    {
        $nextSeq = $currentQ->sequence_no + 1;
        $totalQuestions = $attempt->exam->total_questions ?? $attempt->attemptQuestions()->count();

        if ($nextSeq > $totalQuestions) {
            $this->gradingService->grade($attempt);
            return null;
        }

        $nextQ = AttemptQuestion::where('attempt_id', $attempt->id)
            ->where('sequence_no', $nextSeq)
            ->first();

        if (!$nextQ) {
            $this->gradingService->grade($attempt);
            return null;
        }

        $now = now();
        $overallDeadline = $attempt->overall_deadline_at;
        $seconds = $attempt->exam->seconds_per_question ?? 30;
        $deadline = min((clone $now)->addSeconds($seconds), $overallDeadline);

        $nextQ->update([
            'question_started_at' => $now,
            'deadline_at' => $deadline,
            'status' => 'pending',
        ]);

        return $nextQ;
    }
}
