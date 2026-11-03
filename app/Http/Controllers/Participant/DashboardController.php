<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\ExamAttempt;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get CAT KPM exam
        $exam = Exam::where('code', 'CAT-KPM-2026')->first();

        // Check if user has an attempt
        $activeAttempt = null;
        $latestAttempt = null;

        if ($exam) {
            $latestAttempt = ExamAttempt::where('exam_id', $exam->id)
                ->where('participant_id', $user->id)
                ->latest('attempt_number')
                ->first();

            if ($latestAttempt && $latestAttempt->status === 'in_progress') {
                $activeAttempt = $latestAttempt;
            }
        }

        return view('participant.dashboard', compact('exam', 'activeAttempt', 'latestAttempt'));
    }
}
