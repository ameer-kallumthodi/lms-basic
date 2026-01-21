<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'section_id',
        'course_id',
        'title',
        'lesson_type',
        'duration',
        'video_url',
        'video_type',
        'attachment',
        'attachment_type',
        'summary',
        'order',
        'is_free',
        'batch_id',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'is_free' => 'boolean',
        'batch_id' => 'array',
    ];

    /**
     * Get the section that owns the lesson
     */
    public function section()
    {
        return $this->belongsTo(Section::class, 'section_id');
    }

    /**
     * Get the course that owns the lesson
     */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /**
     * Get batch lessons
     */
    public function batchLessons()
    {
        return $this->hasMany(BatchLesson::class, 'lesson_id');
    }
}
