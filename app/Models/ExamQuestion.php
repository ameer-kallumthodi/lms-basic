<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamQuestion extends BaseModel
{
    use HasFactory;

    protected $table = 'exam_questions';

    protected $fillable = [
        'exam_id',
        'exam_section_id',
        'question_bank_id',
        'marks',
        'negative_marks',
        'order',
    ];

    protected $casts = [
        'marks' => 'integer',
        'negative_marks' => 'decimal:2',
    ];

    /**
     * Get the exam
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    /**
     * Get the exam section
     */
    public function examSection()
    {
        return $this->belongsTo(ExamSection::class, 'exam_section_id');
    }

    /**
     * Get the question bank
     */
    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class, 'question_bank_id');
    }
}
