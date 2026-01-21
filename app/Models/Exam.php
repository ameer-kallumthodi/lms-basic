<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration',
        'total_marks',
        'pass_marks',
        'negative_marking',
        'negative_mark_value',
        'instructions',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'duration' => 'integer',
        'total_marks' => 'integer',
        'pass_marks' => 'integer',
        'negative_marking' => 'boolean',
        'negative_mark_value' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'status' => 'boolean',
    ];

    /**
     * Get exam sections
     */
    public function examSections()
    {
        return $this->hasMany(ExamSection::class, 'exam_id');
    }

    /**
     * Get exam questions
     */
    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_id');
    }

    /**
     * Get exam attempts
     */
    public function examAttempts()
    {
        return $this->hasMany(ExamAttempt::class, 'exam_id');
    }
}
