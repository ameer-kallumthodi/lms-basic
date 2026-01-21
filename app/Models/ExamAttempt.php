<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamAttempt extends BaseModel
{
    use HasFactory;

    protected $table = 'exam_attempts';

    protected $fillable = [
        'exam_id',
        'user_id',
        'started_at',
        'submitted_at',
        'total_marks',
        'obtained_marks',
        'percentage',
        'status',
        'is_passed',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'submitted_at' => 'datetime',
        'total_marks' => 'integer',
        'obtained_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
        'status' => 'string',
        'is_passed' => 'boolean',
    ];

    /**
     * Get the exam
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    /**
     * Get the user
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Get exam attempt answers
     */
    public function examAttemptAnswers()
    {
        return $this->hasMany(ExamAttemptAnswer::class, 'exam_attempt_id');
    }
}
