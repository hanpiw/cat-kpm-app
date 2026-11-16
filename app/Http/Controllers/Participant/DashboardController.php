<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil data ujian CAT KPM secara aman dengan fallback
        $exam = null;
        try {
            $exam = Exam::where('code', 'CAT-KPM-2026')->first();
            if (!$exam) {
                $exam = Exam::where('status', 'active')->first() ?? Exam::first();
            }
        } catch (\Throwable $e) {
            Log::warning('DashboardController exam lookup fallback: ' . $e->getMessage());
            try {
                $exam = Exam::first();
            } catch (\Throwable $e2) {
                $exam = null;
            }
        }

        // Cek sesi pengerjaan ujian peserta
        $activeAttempt = null;
        $latestAttempt = null;

        if ($user) {
            try {
                $attemptQuery = ExamAttempt::where('participant_id', $user->id);
                if ($exam && isset($exam->id)) {
                    $attemptQuery->where('exam_id', $exam->id);
                }
                $latestAttempt = $attemptQuery->latest('attempt_number')->first();

                if ($latestAttempt && $latestAttempt->status === 'in_progress') {
                    $activeAttempt = $latestAttempt;
                }
            } catch (\Throwable $e) {
                Log::error('DashboardController attempt query error: ' . $e->getMessage());
            }
        }

        return view('participant.dashboard', compact('exam', 'activeAttempt', 'latestAttempt'));
    }
}
