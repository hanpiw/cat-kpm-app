<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use App\Models\Question;

return new class extends Migration
{
    public function up(): void
    {
        $minId = Question::min('id');
        // Jika ID soal dimulai di atas 1 (misal 51-100 karena auto-increment sebelumnya tidak direset)
        if ($minId && $minId > 1) {
            Artisan::call('db:seed', [
                '--class' => 'Database\\Seeders\\QuestionSeeder',
                '--force' => true,
            ]);
        }
    }

    public function down(): void
    {
        //
    }
};
