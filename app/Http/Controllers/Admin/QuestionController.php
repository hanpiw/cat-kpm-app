<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\QuestionAnswerKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class QuestionController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();

        $query = Question::with(['category', 'options', 'answerKey.correctOption']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('question_text', 'like', "%{$search}%");
        }

        $sort = $request->input('sort', 'asc');
        $query->orderBy('id', $sort === 'desc' ? 'desc' : 'asc');

        $questions = $query->paginate(15)->withQueryString();

        return view('admin.questions.index', compact('questions', 'categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('sort_order')->get();
        return view('admin.questions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'question_text' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'correct_index' => ['required', 'integer', 'between:0,3'],
        ], [
            'options.size' => 'Setiap soal wajib memiliki tepat 4 opsi jawaban (A, B, C, D).',
            'options.*.required' => 'Teks opsi jawaban tidak boleh kosong.',
            'correct_index.required' => 'Pilih tepat satu opsi sebagai kunci jawaban.',
        ]);

        DB::transaction(function () use ($request) {
            $question = Question::create([
                'category_id' => $request->category_id,
                'created_by' => Auth::id(),
                'question_text' => $request->question_text,
                'explanation' => $request->explanation,
                'status' => $request->status,
            ]);

            $labels = ['A', 'B', 'C', 'D'];
            $correctOptionId = null;

            foreach ($request->options as $index => $text) {
                $option = QuestionOption::create([
                    'question_id' => $question->id,
                    'option_label' => $labels[$index],
                    'option_text' => $text,
                    'sort_order' => $index + 1,
                ]);

                if ($index == $request->correct_index) {
                    $correctOptionId = $option->id;
                }
            }

            QuestionAnswerKey::create([
                'question_id' => $question->id,
                'correct_option_id' => $correctOptionId,
            ]);
        });

        return redirect()->route('admin.questions.index')->with('success', 'Soal dan kunci jawaban berhasil ditambahkan.');
    }

    public function edit(Question $question)
    {
        $categories = Category::orderBy('sort_order')->get();
        $question->load(['options', 'answerKey']);

        return view('admin.questions.edit', compact('question', 'categories'));
    }

    public function update(Request $request, Question $question)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'question_text' => ['required', 'string'],
            'explanation' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,published,archived'],
            'options' => ['required', 'array', 'size:4'],
            'options.*' => ['required', 'string'],
            'correct_index' => ['required', 'integer', 'between:0,3'],
        ]);

        DB::transaction(function () use ($request, $question) {
            $question->update([
                'category_id' => $request->category_id,
                'question_text' => $request->question_text,
                'explanation' => $request->explanation,
                'status' => $request->status,
            ]);

            $labels = ['A', 'B', 'C', 'D'];
            $options = $question->options()->orderBy('sort_order')->get();
            $correctOptionId = null;

            foreach ($request->options as $index => $text) {
                if (isset($options[$index])) {
                    $options[$index]->update([
                        'option_text' => $text,
                    ]);
                    $optId = $options[$index]->id;
                } else {
                    $opt = QuestionOption::create([
                        'question_id' => $question->id,
                        'option_label' => $labels[$index],
                        'option_text' => $text,
                        'sort_order' => $index + 1,
                    ]);
                    $optId = $opt->id;
                }

                if ($index == $request->correct_index) {
                    $correctOptionId = $optId;
                }
            }

            QuestionAnswerKey::updateOrCreate(
                ['question_id' => $question->id],
                ['correct_option_id' => $correctOptionId]
            );
        });

        return redirect()->route('admin.questions.index')->with('success', 'Soal dan kunci jawaban berhasil diperbarui.');
    }

    public function destroy(Question $question)
    {
        // Cek apakah soal sudah ada di attempt_questions
        $isUsed = DB::table('attempt_questions')->where('question_id', $question->id)->exists();

        if ($isUsed) {
            $question->update(['status' => 'archived']);
            return back()->with('warning', 'Soal telah digunakan dalam riwayat attempt ujian. Status soal dialihkan menjadi Archived agar histori tidak rusak.');
        }

        $question->delete();
        return redirect()->route('admin.questions.index')->with('success', 'Soal berhasil dihapus.');
    }
}
