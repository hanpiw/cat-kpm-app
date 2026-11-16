<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\Exam;
use App\Models\Category;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Periksa dan perbaiki kolom pada tabel exams
        if (Schema::hasTable('exams')) {
            Schema::table('exams', function (Blueprint $table) {
                if (!Schema::hasColumn('exams', 'code')) {
                    $table->string('code', 60)->nullable()->unique();
                }
                if (!Schema::hasColumn('exams', 'seconds_per_question')) {
                    $table->unsignedSmallInteger('seconds_per_question')->default(30);
                }
                if (!Schema::hasColumn('exams', 'instructions')) {
                    $table->text('instructions')->nullable();
                }
                if (!Schema::hasColumn('exams', 'duration_minutes')) {
                    $table->unsignedSmallInteger('duration_minutes')->default(25);
                }
                if (!Schema::hasColumn('exams', 'total_questions')) {
                    $table->unsignedSmallInteger('total_questions')->default(50);
                }
                if (!Schema::hasColumn('exams', 'status')) {
                    $table->string('status', 20)->default('active');
                }
                if (!Schema::hasColumn('exams', 'opens_at')) {
                    $table->dateTime('opens_at')->nullable();
                }
                if (!Schema::hasColumn('exams', 'closes_at')) {
                    $table->dateTime('closes_at')->nullable();
                }
                if (!Schema::hasColumn('exams', 'created_by')) {
                    $table->unsignedBigInteger('created_by')->nullable();
                }
            });

            // Migrasi data legacy jika kolom lama ada
            if (Schema::hasColumn('exams', 'per_question_seconds') && Schema::hasColumn('exams', 'seconds_per_question')) {
                DB::table('exams')->whereNull('seconds_per_question')->orWhere('seconds_per_question', 0)->update([
                    'seconds_per_question' => DB::raw('per_question_seconds')
                ]);
            }

            if (Schema::hasColumn('exams', 'is_active') && Schema::hasColumn('exams', 'status')) {
                DB::table('exams')->whereNull('status')->orWhere('status', '')->update([
                    'status' => DB::raw("CASE WHEN is_active = 1 THEN 'active' ELSE 'closed' END")
                ]);
            }

            // Pastikan exam CAT-KPM-2026 ada dan statusnya aktif
            $exam = Exam::where('code', 'CAT-KPM-2026')->first();
            if (!$exam) {
                // Cari exam yang mungkin belum memiliki code
                $firstExam = Exam::first();
                if ($firstExam) {
                    $firstExam->update([
                        'code' => 'CAT-KPM-2026',
                        'title' => $firstExam->title ?: 'CAT KPM',
                        'status' => 'active',
                        'total_questions' => 50,
                        'seconds_per_question' => 30,
                        'duration_minutes' => 25,
                    ]);
                } else {
                    Exam::create([
                        'title' => 'CAT KPM',
                        'code' => 'CAT-KPM-2026',
                        'instructions' => 'Ujian CAT KPM terdiri dari 50 soal pilihan ganda. Waktu pengerjaan maksimal 30 detik untuk setiap soal dengan total durasi 25 menit.',
                        'total_questions' => 50,
                        'seconds_per_question' => 30,
                        'duration_minutes' => 25,
                        'status' => 'active',
                    ]);
                }
            } else {
                if ($exam->status !== 'active') {
                    $exam->update(['status' => 'active']);
                }
            }
        }

        // 2. Perbaiki penamaan kategori jika masih Server Access / Sever Access
        Category::where('slug', 'server-access')
            ->orWhere('name', 'Sever Access')
            ->orWhere('name', 'Server Access')
            ->update([
                'name' => 'Safer Access',
                'slug' => 'safer-access',
                'description' => 'Materi kerangka kerja Safer Access (Akses Lebih Aman) dan operasional.',
            ]);
    }

    public function down(): void
    {
        // No destructive reverse
    }
};
