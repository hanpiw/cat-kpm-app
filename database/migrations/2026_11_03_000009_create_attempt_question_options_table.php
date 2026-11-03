<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attempt_question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_question_id')->constrained('attempt_questions')->cascadeOnDelete();
            $table->foreignId('source_option_id')->constrained('question_options')->cascadeOnDelete();
            $table->char('option_label_snapshot', 1);
            $table->text('option_text_snapshot');
            $table->unsignedSmallInteger('sort_order');

            $table->unique(['attempt_question_id', 'source_option_id'], 'att_q_opt_source_unique');
            $table->unique(['attempt_question_id', 'sort_order'], 'att_q_opt_sort_unique');
        });

        Schema::table('attempt_questions', function (Blueprint $table) {
            $table->foreign('selected_attempt_option_id')
                ->references('id')
                ->on('attempt_question_options')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('attempt_questions', function (Blueprint $table) {
            $table->dropForeign(['selected_attempt_option_id']);
        });

        Schema::dropIfExists('attempt_question_options');
    }
};
