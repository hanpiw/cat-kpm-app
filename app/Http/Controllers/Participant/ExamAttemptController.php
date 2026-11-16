<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use App\Services\ExamAttemptService;
use App\Services\GradingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamAttemptController extends Controller
{
    protected ExamAttemptService $attemptService;
    protected GradingService $gradingService;

    public function __construct(ExamAttemptService $attemptService, GradingService $gradingService)
    {
        $this->attemptService = $attemptService;
        $this->gradingService = $gradingService;
    }

    public function start(Exam $exam)
    {
        $user = Auth::user();

        if (isset($exam->status) && $exam->status !== 'active') {
            return redirect()->route('participant.dashboard')->with('error', 'Sesi ujian CAT KPM sedang tidak aktif.');
        }

        try {
            $attempt = $this->attemptService->startAttempt($user, $exam);

            if ($attempt->status === 'completed') {
                return redirect()->route('participant.attempt.result', $attempt);
            }

            return redirect()->route('participant.attempt.show', $attempt);
        } catch (\Throwable $e) {
            return redirect()->route('participant.dashboard')->with('error', $e->getMessage());
        }
    }

    public function show(ExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status === 'reset') {
            return redirect()->route('participant.dashboard')->with('info', 'Sesi ujian ini telah direset oleh administrator. Anda dapat memulai sesi ujian ulang.');
        }

        if ($attempt->status === 'completed') {
            return redirect()->route('participant.attempt.result', $attempt);
        }

        return view('participant.exam', compact('attempt'));
    }

    public function currentQuestion(ExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status === 'reset') {
            return response()->json([
                'status' => 'reset',
                'redirect' => route('participant.dashboard'),
            ]);
        }

        $data = $this->attemptService->getCurrentQuestionData($attempt);
        return response()->json($data);
    }

    public function submitAnswer(Request $request, ExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status === 'reset') {
            return response()->json([
                'success' => false,
                'status' => 'reset',
                'message' => 'Sesi ujian telah direset oleh administrator.',
                'redirect' => route('participant.dashboard'),
            ]);
        }

        $request->validate([
            'attempt_question_id' => ['required', 'integer'],
            'selected_option_id' => ['required', 'integer'],
        ]);

        $res = $this->attemptService->submitAnswer(
            $attempt,
            (int) $request->input('attempt_question_id'),
            (int) $request->input('selected_option_id')
        );

        return response()->json($res);
    }

    public function advance(ExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status === 'reset') {
            return response()->json([
                'status' => 'reset',
                'redirect' => route('participant.dashboard'),
            ]);
        }

        $res = $this->attemptService->advance($attempt);
        return response()->json($res);
    }

    public function result(ExamAttempt $attempt)
    {
        $this->authorizeAttempt($attempt);

        if ($attempt->status === 'in_progress') {
            // Jika belum selesai, periksa apakah overall deadline sudah habis
            if ($attempt->overall_deadline_at && now()->greaterThanOrEqualTo($attempt->overall_deadline_at)) {
                $this->gradingService->grade($attempt);
            } else {
                return redirect()->route('participant.attempt.show', $attempt);
            }
        }

        return view('participant.result', compact('attempt'));
    }

    protected function authorizeAttempt(ExamAttempt $attempt): void
    {
        if ($attempt->participant_id !== Auth::id()) {
            abort(403, 'Akses ditolak. Anda tidak memiliki izin mengakses sesi ujian ini.');
        }
    }
}
