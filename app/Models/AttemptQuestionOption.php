<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptQuestionOption extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'attempt_question_id',
        'source_option_id',
        'option_label_snapshot',
        'option_text_snapshot',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'attempt_question_id' => 'integer',
            'source_option_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function attemptQuestion(): BelongsTo
    {
        return $this->belongsTo(AttemptQuestion::class, 'attempt_question_id');
    }

    public function sourceOption(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class, 'source_option_id');
    }
}
