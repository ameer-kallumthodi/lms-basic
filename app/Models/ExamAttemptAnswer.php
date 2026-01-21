<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttemptAnswer extends BaseModel
{
    use HasFactory;

    protected $table = 'exam_attempt_answers';

    protected $fillable = [
        'exam_attempt_id',
        'question_bank_id',
        'answer',
        'marks_obtained',
        'is_correct',
    ];

    protected $casts = [
        'answer' => 'array',
        'marks_obtained' => 'decimal:2',
        'is_correct' => 'boolean',
    ];

    /**
     * Get the exam attempt
     */
    public function examAttempt()
    {
        return $this->belongsTo(ExamAttempt::class, 'exam_attempt_id');
    }

    /**
     * Get the question bank
     */
    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class, 'question_bank_id');
    }
}
