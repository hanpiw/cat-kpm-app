<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title', 150);
            $table->string('code', 60)->unique();
            $table->text('instructions')->nullable();
            $table->unsignedSmallInteger('total_questions')->default(50);
            $table->unsignedSmallInteger('seconds_per_question')->default(30);
            $table->unsignedSmallInteger('duration_minutes')->default(25);
            $table->enum('status', ['draft', 'published', 'active', 'closed'])->default('draft');
            $table->dateTime('opens_at')->nullable();
            $table->dateTime('closes_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'opens_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
