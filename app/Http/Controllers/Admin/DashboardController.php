<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Question;
use App\Models\ExamAttempt;

class DashboardController extends Controller
{
    public function index()
    {
        $totalParticipants = User::where('role', 'participant')->count();
        $inProgressCount = ExamAttempt::where('status', 'in_progress')->count();
        $completedCount = ExamAttempt::where('status', 'completed')->count();
        $totalQuestions = Question::where('status', 'published')->count();

        $recentAttempts = ExamAttempt::with('participant')
            ->latest('updated_at')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalParticipants',
            'inProgressCount',
            'completedCount',
            'totalQuestions',
            'recentAttempts'
        ));
    }
}
