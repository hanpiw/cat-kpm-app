<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Category;
use App\Models\Question;
use App\Models\ExamCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['examCategories.category', 'creator'])
            ->withCount('attempts')
            ->get();

        // Check composition status for CAT KPM
        $compositionStatus = $this->checkComposition();

        return view('admin.exams.index', compact('exams', 'compositionStatus'));
    }

    public function edit(Exam $exam)
    {
        $exam->load('examCategories.category');
        $compositionStatus = $this->checkComposition();

        return view('admin.exams.edit', compact('exam', 'compositionStatus'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'instructions' => ['nullable', 'string'],
            'seconds_per_question' => ['required', 'integer', 'min:10', 'max:120'],
            'duration_minutes' => ['required', 'integer', 'min:5', 'max:180'],
            'status' => ['required', 'in:draft,published,active,closed'],
        ]);

        if (in_array($validated['status'], ['published', 'active'])) {
            $comp = $this->checkComposition();
            if (!$comp['valid']) {
                return back()->with('error', 'Ujian tidak dapat diaktifkan! ' . $comp['message'])->withInput();
            }
        }

        $exam->update($validated);

        return redirect()->route('admin.exams.index')->with('success', 'Konfigurasi ujian berhasil disimpan.');
    }

    public function toggleStatus(Exam $exam)
    {
        if ($exam->status !== 'active') {
            $comp = $this->checkComposition();
            if (!$comp['valid']) {
                return back()->with('error', 'Ujian tidak dapat diaktifkan! ' . $comp['message']);
            }
            $exam->update(['status' => 'active']);
            $msg = 'Ujian CAT KPM sekarang AKTIF dan dapat diakses peserta.';
        } else {
            $exam->update(['status' => 'closed']);
            $msg = 'Ujian CAT KPM sekarang DITUTUP.';
        }

        return back()->with('success', $msg);
    }

    private function checkComposition(): array
    {
        $catKepalangmerahan = Category::where('slug', 'kepalangmerahan')->first();
        $catHpi = Category::where('slug', 'hpi')->first();
        $catServerAccess = Category::where('slug', 'server-access')->first();

        $countKep = $catKepalangmerahan ? Question::where('category_id', $catKepalangmerahan->id)->where('status', 'published')->count() : 0;
        $countHpi = $catHpi ? Question::where('category_id', $catHpi->id)->where('status', 'published')->count() : 0;
        $countSa = $catServerAccess ? Question::where('category_id', $catServerAccess->id)->where('status', 'published')->count() : 0;
        $total = $countKep + $countHpi + $countSa;

        $isValid = ($countKep >= 20 && $countHpi >= 15 && $countSa >= 15 && $total >= 50);

        return [
            'valid' => $isValid,
            'kepalangmerahan' => ['available' => $countKep, 'required' => 20, 'ok' => $countKep >= 20],
            'hpi' => ['available' => $countHpi, 'required' => 15, 'ok' => $countHpi >= 15],
            'server_access' => ['available' => $countSa, 'required' => 15, 'ok' => $countSa >= 15],
            'total' => ['available' => $total, 'required' => 50, 'ok' => $total >= 50],
            'message' => $isValid 
                ? 'Komposisi bank soal valid (20 Kepalangmerahan, 15 HPI, 15 Server Access).' 
                : "Jumlah soal belum mencukupi. Butuh minimal 20 Kepalangmerahan (ada {$countKep}), 15 HPI (ada {$countHpi}), dan 15 Server Access (ada {$countSa}).",
        ];
    }
}
