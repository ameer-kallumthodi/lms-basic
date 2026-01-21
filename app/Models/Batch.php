<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Batch extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'batch',
        'start_date',
        'end_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'status' => 'boolean',
    ];

    /**
     * Get the course that owns the batch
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
        return $this->hasMany(BatchLesson::class, 'batch_id');
    }

    /**
     * Get batch course access
     */
    public function batchCourseAccess()
    {
        return $this->hasMany(BatchCourseAccess::class, 'batch_id');
    }
}
