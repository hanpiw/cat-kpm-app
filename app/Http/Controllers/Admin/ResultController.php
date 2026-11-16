<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExamAttempt;
use App\Models\Exam;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResultController extends Controller
{
    public function index(Request $request)
    {
        $query = ExamAttempt::with(['participant', 'exam']);

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->whereHas('participant', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('participant_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $attempts = $query->orderByDesc('score')->latest('updated_at')->paginate(20)->withQueryString();

        return view('admin.results.index', compact('attempts'));
    }

    public function show(ExamAttempt $attempt)
    {
        $attempt->load([
            'participant',
            'exam',
            'attemptQuestions.options',
            'attemptQuestions.selectedOption',
            'attemptQuestions.question.answerKey.correctOption'
        ]);

        return view('admin.results.show', compact('attempt'));
    }

    public function regradeAttempt(ExamAttempt $attempt)
    {
        $gradingService = app(\App\Services\GradingService::class);
        $gradingService->grade($attempt, force: true);

        return back()->with('success', "Nilai Attempt #{$attempt->attempt_number} milik {$attempt->participant->name} telah berhasil dihitung ulang & disinkronkan dengan kunci jawaban resmi. Skor akhir: {$attempt->score}/100 (Benar: {$attempt->total_correct}, Salah: {$attempt->total_wrong}, Kosong: {$attempt->total_unanswered}).");
    }

    public function resetAttempt(Request $request, ExamAttempt $attempt)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ], [
            'reason.required' => 'Wajib mencantumkan alasan reset attempt demi integritas ujian.',
        ]);

        if ($attempt->status === 'reset') {
            return back()->with('error', 'Attempt ini sudah berstatus reset sebelumnya.');
        }

        // Tandai attempt lama sebagai 'reset'
        $attempt->update([
            'status' => 'reset',
        ]);

        return back()->with('success', "Attempt #{$attempt->attempt_number} milik {$attempt->participant->name} telah di-reset. Peserta sekarang dapat memulai attempt baru.");
    }

    public function exportCsv(): StreamedResponse
    {
        $fileName = 'rekap_cat_kpm_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$fileName\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () {
            $handle = fopen('php://output', 'w');

            // Header kolom
            fputcsv($handle, [
                'No',
                'Nama Peserta',
                'Username',
                'Kode Peserta',
                'Attempt Ke',
                'Status',
                'Jumlah Benar',
                'Jumlah Salah',
                'Tidak Dijawab',
                'Skor Akhir (Max 100)',
                'Waktu Mulai',
                'Waktu Selesai',
            ]);

            $attempts = ExamAttempt::with('participant')
                ->where('status', '!=', 'reset')
                ->orderByDesc('score')
                ->get();

            foreach ($attempts as $index => $att) {
                fputcsv($handle, [
                    $index + 1,
                    $att->participant->name ?? '-',
                    $att->participant->username ?? '-',
                    $att->participant->participant_code ?? '-',
                    $att->attempt_number,
                    $att->status,
                    $att->total_correct,
                    $att->total_wrong,
                    $att->total_unanswered,
                    $att->score,
                    $att->started_at ? $att->started_at->format('Y-m-d H:i:s') : '-',
                    $att->finished_at ? $att->finished_at->format('Y-m-d H:i:s') : '-',
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }
}
