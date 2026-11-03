<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionAnswerKey extends Model
{
    protected $primaryKey = 'question_id';
    public $incrementing = false;

    protected $fillable = [
        'question_id',
        'correct_option_id',
    ];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function correctOption(): BelongsTo
    {
        return $this->belongsTo(QuestionOption::class, 'correct_option_id');
    }
}
