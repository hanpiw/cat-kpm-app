<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExamAttempt extends Model
{
    protected $fillable = [
        'exam_id',
        'participant_id',
        'attempt_number',
        'status',
        'started_at',
        'overall_deadline_at',
        'finished_at',
        'total_correct',
        'total_wrong',
        'total_unanswered',
        'score',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'overall_deadline_at' => 'datetime',
            'finished_at' => 'datetime',
            'total_correct' => 'integer',
            'total_wrong' => 'integer',
            'total_unanswered' => 'integer',
            'score' => 'float',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'participant_id');
    }

    public function attemptQuestions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class, 'attempt_id')->orderBy('sequence_no');
    }

    public function currentQuestion(): HasOne
    {
        return $this->hasOne(AttemptQuestion::class, 'attempt_id')
            ->where('status', 'pending')
            ->orderBy('sequence_no');
    }
}
