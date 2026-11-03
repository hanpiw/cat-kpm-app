<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempt_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('exam_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->unsignedSmallInteger('sequence_no');
            $table->text('question_text_snapshot');
            $table->enum('status', ['pending', 'answered', 'timed_out'])->default('pending');
            $table->dateTime('question_started_at')->nullable();
            $table->dateTime('deadline_at')->nullable();
            $table->dateTime('answered_at')->nullable();
            $table->unsignedBigInteger('selected_attempt_option_id')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();

            $table->unique(['attempt_id', 'sequence_no']);
            $table->unique(['attempt_id', 'question_id']);
            $table->index(['attempt_id', 'status', 'sequence_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attempt_questions');
    }
};
