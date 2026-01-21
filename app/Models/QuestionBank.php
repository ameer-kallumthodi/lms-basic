<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionBank extends BaseModel
{
    use HasFactory;

    protected $table = 'question_bank';

    protected $fillable = [
        'question',
        'question_type',
        'question_sub_type',
        'options',
        'correct_answers',
        'marks',
        'negative_marks',
        'explanation',
        'difficulty_level',
        'subject',
        'topic',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'options' => 'array',
        'correct_answers' => 'array',
        'marks' => 'integer',
        'negative_marks' => 'decimal:2',
    ];

    /**
     * Get exam questions
     */
    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'question_bank_id');
    }
}
