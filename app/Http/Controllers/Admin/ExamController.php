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
        $exam = Exam::where('code', 'CAT-KPM-2026')->first() ?? Exam::first();

        // Proporsi kategori: Kepalangmerahan 40%, HPI 30%, Safer Access 30% (Total 100 Soal)
        $reqKep = $exam ? ($exam->examCategories()->where('category_id', 1)->value('question_count') ?? 40) : 40;
        $reqHpi = $exam ? ($exam->examCategories()->where('category_id', 2)->value('question_count') ?? 30) : 30;
        $reqSa  = $exam ? ($exam->examCategories()->where('category_id', 3)->value('question_count') ?? 30) : 30;
        $reqTotal = $reqKep + $reqHpi + $reqSa;

        $catKepalangmerahan = Category::where('slug', 'kepalangmerahan')->first();
        $catHpi = Category::where('slug', 'hpi')->first();
        $catSaferAccess = Category::where('slug', 'safer-access')->orWhere('slug', 'server-access')->first();

        $countKep = $catKepalangmerahan ? Question::where('category_id', $catKepalangmerahan->id)->where('status', 'published')->count() : 0;
        $countHpi = $catHpi ? Question::where('category_id', $catHpi->id)->where('status', 'published')->count() : 0;
        $countSa = $catSaferAccess ? Question::where('category_id', $catSaferAccess->id)->where('status', 'published')->count() : 0;
        $total = $countKep + $countHpi + $countSa;

        $isValid = ($countKep >= $reqKep && $countHpi >= $reqHpi && $countSa >= $reqSa && $total >= $reqTotal);

        return [
            'valid' => $isValid,
            'kepalangmerahan' => ['available' => $countKep, 'required' => $reqKep, 'ok' => $countKep >= $reqKep],
            'hpi' => ['available' => $countHpi, 'required' => $reqHpi, 'ok' => $countHpi >= $reqHpi],
            'safer_access' => ['available' => $countSa, 'required' => $reqSa, 'ok' => $countSa >= $reqSa],
            'server_access' => ['available' => $countSa, 'required' => $reqSa, 'ok' => $countSa >= $reqSa],
            'total' => ['available' => $total, 'required' => $reqTotal, 'ok' => $total >= $reqTotal],
            'message' => $isValid 
                ? "Komposisi bank soal valid ({$reqKep} Kepalangmerahan, {$reqHpi} HPI, {$reqSa} Safer Access, Total: {$total} soal)." 
                : "Jumlah soal belum mencukupi. Butuh minimal {$reqKep} Kepalangmerahan (ada {$countKep}), {$reqHpi} HPI (ada {$countHpi}), dan {$reqSa} Safer Access (ada {$countSa}).",
        ];
    }
}
