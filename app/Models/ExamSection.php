<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSection extends BaseModel
{
    use HasFactory;

    protected $table = 'exam_sections';

    protected $fillable = [
        'exam_id',
        'title',
        'description',
        'order',
        'created_by',
        'updated_by',
    ];

    /**
     * Get the exam
     */
    public function exam()
    {
        return $this->belongsTo(Exam::class, 'exam_id');
    }

    /**
     * Get exam questions for this section
     */
    public function examQuestions()
    {
        return $this->hasMany(ExamQuestion::class, 'exam_section_id');
    }
}
