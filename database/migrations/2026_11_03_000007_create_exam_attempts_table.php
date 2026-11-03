<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->foreignId('participant_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedSmallInteger('attempt_number')->default(1);
            $table->enum('status', ['in_progress', 'completed', 'expired', 'reset'])->default('in_progress');
            $table->dateTime('started_at')->nullable();
            $table->dateTime('overall_deadline_at')->nullable();
            $table->dateTime('finished_at')->nullable();
            $table->unsignedSmallInteger('total_correct')->default(0);
            $table->unsignedSmallInteger('total_wrong')->default(0);
            $table->unsignedSmallInteger('total_unanswered')->default(0);
            $table->decimal('score', 5, 2)->default(0);
            $table->timestamps();

            $table->unique(['exam_id', 'participant_id', 'attempt_number']);
            $table->index(['exam_id', 'status']);
            $table->index(['participant_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_attempts');
    }
};
