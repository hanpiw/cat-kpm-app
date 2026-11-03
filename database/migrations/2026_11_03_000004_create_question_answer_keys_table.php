<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_answer_keys', function (Blueprint $table) {
            $table->foreignId('question_id')->primary()->constrained('questions')->cascadeOnDelete();
            $table->foreignId('correct_option_id')->constrained('question_options')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_answer_keys');
    }
};
