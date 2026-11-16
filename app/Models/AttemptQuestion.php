<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AttemptQuestion extends Model
{
    protected $fillable = [
        'attempt_id',
        'question_id',
        'sequence_no',
        'question_text_snapshot',
        'status',
        'question_started_at',
        'deadline_at',
        'answered_at',
        'selected_attempt_option_id',
        'is_correct',
    ];

    protected function casts(): array
    {
        return [
            'attempt_id' => 'integer',
            'question_id' => 'integer',
            'sequence_no' => 'integer',
            'selected_attempt_option_id' => 'integer',
            'question_started_at' => 'datetime',
            'deadline_at' => 'datetime',
            'answered_at' => 'datetime',
            'is_correct' => 'boolean',
        ];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function options(): HasMany
    {
        return $this->hasMany(AttemptQuestionOption::class, 'attempt_question_id')->orderBy('sort_order');
    }

    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(AttemptQuestionOption::class, 'selected_attempt_option_id');
    }
}
