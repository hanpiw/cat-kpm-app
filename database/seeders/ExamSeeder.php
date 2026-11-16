<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Exam;
use App\Models\ExamCategory;
use App\Models\Category;
use App\Models\User;

class ExamSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $adminId = $admin ? $admin->id : null;

        $catKepalangmerahan = Category::where('slug', 'kepalangmerahan')->firstOrFail();
        $catHpi = Category::where('slug', 'hpi')->firstOrFail();
        $catSaferAccess = Category::where('slug', 'safer-access')->orWhere('slug', 'server-access')->firstOrFail();

        $exam = Exam::updateOrCreate(
            ['code' => 'CAT-KPM-2026'],
            [
                'created_by' => $adminId,
                'title' => 'CAT KPM',
                'instructions' => 'Ujian CAT KPM terdiri dari 100 soal pilihan ganda. Waktu pengerjaan maksimal 30 detik untuk setiap soal dengan total durasi 50 menit. Navigasi satu arah; jawaban yang sudah dipilih akan terkunci dan tidak dapat diubah.',
                'total_questions' => 100,
                'seconds_per_question' => 30,
                'duration_minutes' => 50,
                'status' => 'active',
                'opens_at' => now()->subDay(),
                'closes_at' => now()->addDays(7),
            ]
        );

        // Delete existing exam categories if any
        ExamCategory::where('exam_id', $exam->id)->delete();

        ExamCategory::create([
            'exam_id' => $exam->id,
            'category_id' => $catKepalangmerahan->id,
            'question_count' => 40,
            'sort_order' => 1,
        ]);

        ExamCategory::create([
            'exam_id' => $exam->id,
            'category_id' => $catHpi->id,
            'question_count' => 30,
            'sort_order' => 2,
        ]);

        ExamCategory::create([
            'exam_id' => $exam->id,
            'category_id' => $catSaferAccess->id,
            'question_count' => 30,
            'sort_order' => 3,
        ]);
    }
}
